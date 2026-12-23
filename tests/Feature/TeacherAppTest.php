<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Plan;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherAppTest extends TestCase
{
    use RefreshDatabase;

    private function teacher(array $extra = []): Teacher
    {
        $user = User::factory()->create(['role' => 'teacher']);

        return Teacher::create($extra + ['user_id' => $user->id, 'first_name' => 'T', 'email' => $user->email, 'phone' => '1']);
    }

    private function subscribe(Teacher $t, array $extra = []): void
    {
        $t->subscriptions()->create($extra + ['leads_total' => 4, 'leads_used' => 1, 'start_date' => now()->subDays(200), 'status' => 'active']);
    }

    public function test_leads_page_hides_the_phone_until_unlocked(): void
    {
        $t = $this->teacher();
        $this->subscribe($t);
        $lead = Enquiry::create(['student_name' => 'Kartik', 'phone' => '8123456789', 'grade' => 'X', 'budget' => '5000-7000', 'requirements' => 'Evening only']);
        $this->actingAs($t->user);

        $this->get('/app/leads')->assertSee('Tutor Needed For All Subjects (X)')->assertSee('Kartik')
            ->assertSee('₹5000-7000')->assertSee('Evening only')->assertDontSee('8123456789');

        $this->post("/app/leads/{$lead->id}/unlock");
        $this->get('/app/leads')->assertSee('8123456789');
    }

    public function test_expired_plan_cannot_unlock(): void
    {
        $t = $this->teacher();
        $this->subscribe($t, ['end_date' => now()->subDay()]);
        $this->assertNull($t->activeSubscription());

        $t->subscriptions()->update(['end_date' => now()->toDateString()]); // last valid day
        $this->assertNotNull($t->activeSubscription());
    }

    public function test_renewing_early_keeps_the_old_credits(): void
    {
        $t = $this->teacher();
        $this->subscribe($t, ['leads_total' => 2, 'end_date' => now()->addDays(5)]);  // 1 left
        $this->subscribe($t, ['leads_total' => 20, 'leads_used' => 0, 'end_date' => now()->addDays(180)]);
        $this->actingAs($t->user);
        $this->get('/app/leads')->assertSee('Remaining: <strong>21</strong>', false);

        foreach ([1, 2] as $i) {
            $lead = Enquiry::create(['student_name' => "S$i", 'phone' => "$i", 'grade' => 'V']);
            $this->assertNotNull($lead->unlockFor($t));
        }
        $this->assertSame([2, 1], $t->subscriptions()->orderBy('id')->pluck('leads_used')->all());
    }

    public function test_dashboard_counts_opened_enquiries_by_period(): void
    {
        $this->travelTo('2026-03-31 12:00:00'); // a 31st: "last month" must be February, not March
        $t = $this->teacher();
        $this->subscribe($t);
        foreach (['2026-03-31 09:00', '2026-03-10 09:00', '2026-02-20 09:00', '2025-12-20 09:00'] as $i => $at) {
            $e = Enquiry::create(['student_name' => "S$i", 'phone' => "$i", 'grade' => 'V']);
            $t->enquiryViews()->create(['enquiry_id' => $e->id])->forceFill(['created_at' => $at])->save();
        }

        $res = $this->actingAs($t->user)->get('/app')->assertOk()->assertSee('1 of 4 enquiries used')->assertSee('+100% compared to last month');
        $this->assertSame(4, $res->viewData('opened'));
        $charts = $res->viewData('charts');
        $this->assertSame([0, 1, 2], array_values(array_slice($charts['Monthly'], 0, 3)));
        $this->assertCount(12, $charts['Monthly']);
        $this->assertSame(1, $charts['Daily']['Tue']);
        $this->assertCount(8, $charts['Weekly']);
    }

    public function test_invoice_opens_only_for_own_approved_payment(): void
    {
        $t = $this->teacher();
        $plan = Plan::create(['name' => 'Gold plan', 'students' => 30, 'price' => 7670]);
        $tx = $t->transactions()->create(['plan_id' => $plan->id, 'email' => $t->email, 'amount' => 7670, 'plan_label' => 'Gold plan', 'payment_id' => 'TXN1', 'status' => 'Pending']);
        $this->actingAs($t->user);

        $this->get('/app/invoices')->assertSee('Admin Approval Pending');
        $this->get("/app/invoices/{$tx->id}")->assertNotFound();

        $tx->update(['status' => 'Completed']);
        $this->get("/app/invoices/{$tx->id}")->assertOk()->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload("invoice-{$tx->id}.pdf");
        $this->actingAs($this->teacher()->user)->get("/app/invoices/{$tx->id}")->assertNotFound();
    }

    public function test_personal_tab_updates_login_email_and_rejects_a_taken_one(): void
    {
        $t = $this->teacher();
        $other = $this->teacher();
        $form = ['section' => 'personal', 'first_name' => 'Asha', 'last_name' => 'V', 'phone' => '99', 'date_of_birth' => '1995-04-02'];
        $this->actingAs($t->user);

        $this->post('/app/settings', $form + ['email' => $other->email])->assertSessionHasErrors('email');
        $this->post('/app/settings', $form + ['email' => 'new@x.test'])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', ['id' => $t->user_id, 'email' => 'new@x.test', 'name' => 'Asha V']);
        $this->assertSame('1995-04-02', $t->fresh()->date_of_birth->format('Y-m-d'));
    }

    public function test_professional_tab_saves(): void
    {
        $t = $this->teacher();
        $this->actingAs($t->user)->post('/app/settings', [
            'section' => 'professional', 'gender' => 'F', 'experience' => 5, 'expected_fees' => 600,
            'teaching_mode' => 'Hybrid', 'vehicle_owned' => 1, 'qualifications' => 'B.Ed',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('teachers', ['id' => $t->id, 'experience' => 5, 'vehicle_owned' => 1, 'teaching_mode' => 'Hybrid']);
    }

    public function test_subjects_tab_keeps_only_known_names_and_feeds_public_search(): void
    {
        $t = $this->teacher(['first_name' => 'Zoya']);
        $this->actingAs($t->user);

        $this->post('/app/settings', ['section' => 'subjects', 'class_subjects' => ['VII' => ['Hacking', ['x']]]])->assertSessionHasErrors('class_subjects');
        $this->post('/app/settings', ['section' => 'subjects', 'class_subjects' => [
            'VII' => ['All Subjects', 'Hacking'], 'B.Ed' => ['Philosophy'], 'Fake' => ['English'],
        ]])->assertSessionHasNoErrors();

        $t->refresh();
        $this->assertEquals(['VII' => ['All Subjects'], 'B.Ed' => ['Philosophy']], $t->class_subjects);
        $this->assertSame('Class VI–VIII, Undergraduate', $t->classes);
        $this->get('/teachers?subject=Physics')->assertSee('Zoya'); // "All Subjects" matches any subject
        $this->get('/teachers?class=Nursery')->assertDontSee('Zoya');
    }

    public function test_signup_subjects_are_shown_as_picked_until_saved(): void
    {
        $t = $this->teacher(['subjects' => 'English, Hindi', 'classes' => 'Class IX–X']);

        $this->assertSame(['IX' => ['English', 'Hindi'], 'X' => ['English', 'Hindi']], $t->pickedSubjects());
    }

    public function test_enquiry_with_blank_sessions_is_saved(): void
    {
        $this->post('/forms', [
            'student_name' => 'Blank', 'phone' => '9', 'gender_required' => 'Any', 'teaching_mode' => 'Online',
            'grade' => 'VII', 'subjects' => ['Hindi'], 'sessions_per_month' => '',
        ])->assertRedirect('/forms');

        $this->assertDatabaseHas('enquiries', ['student_name' => 'Blank', 'sessions_per_month' => 0]);
    }
}
