<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Plan;
use App\Models\Teacher;
use App\Models\User;
use App\Notifications\NewEnquiry;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    private function teacher(array $picks = [], ?array $features = null, int $used = 0, array $attributes = []): Teacher
    {
        $u = User::factory()->create(['role' => 'teacher']);
        $t = Teacher::create($attributes + ['user_id' => $u->id, 'first_name' => 'T', 'email' => $u->email, 'phone' => '7000012345']);
        if ($picks) {
            $t->savePickedSubjects($picks);
        }
        if ($features !== null) {
            $plan = Plan::create(['name' => 'P', 'students' => 5, 'price' => 1, 'features' => $features]);
            $t->subscriptions()->create(['plan_id' => $plan->id, 'leads_total' => 5, 'leads_used' => $used, 'start_date' => now(), 'status' => 'active']);
        }

        return $t;
    }

    private function enquiry(array $data = []): Enquiry
    {
        return Enquiry::create($data + ['student_name' => 'Hidden Name', 'phone' => '8123456789', 'email' => 'parent@x.test',
            'grade' => 'VII', 'subjects' => 'English', 'budget' => '5000-7000', 'location' => 'Saket', 'requirements' => 'Secret note']);
    }

    public function test_students_page_filters_and_never_shows_contact_details(): void
    {
        $this->enquiry();
        $this->enquiry(['location' => 'Noida', 'grade' => 'XI', 'budget' => '9000']);
        $this->enquiry(['location' => 'Rohini', 'budget' => 'As per demo']);
        $this->enquiry(['location' => 'Dwarka', 'status' => 'Closed']);

        foreach (['/students', '/'] as $url) {
            $res = $this->get($url)->assertOk()->assertSee('Saket')->assertDontSee('Dwarka');
            foreach (['Hidden Name', '8123456789', 'parent@x.test', 'Secret note'] as $private) {
                $res->assertDontSee($private);
            }
        }

        $found = fn (array $q) => $this->get('/students?'.http_build_query($q))->assertOk()->viewData('enquiries')->pluck('location')->sort()->values()->all();
        $this->assertSame(['Saket'], $found(['budget' => '5000-8000']));
        $this->assertSame(['Noida'], $found(['budget' => '8000+']));
        $this->assertSame([], $found(['budget' => '0-3000'])); // "As per demo" has no number, so it is not "cheap"
        $this->assertSame(['Noida'], $found(['class' => 'Class XI–XII']));
        $this->assertSame(['Saket'], $found(['q' => 'saket']));
        $this->get('/students?sort=budget')->assertSeeInOrder(['Lead #2', 'Lead #1']);
    }

    public function test_teacher_profile_and_search_hide_private_details(): void
    {
        $t = $this->teacher(attributes: ['first_name' => 'Zoya', 'experience' => 4, 'expected_fees' => 500, 'location' => 'Saket', 'billing_address' => '12 Secret Lane']);
        $this->get("/teachers/{$t->id}")->assertOk()->assertSee('Zoya')->assertDontSee($t->phone)->assertDontSee($t->email)->assertDontSee('Secret Lane');
        $this->get('/teachers?experience=3-5&fees=400-600')->assertSee('Zoya')->assertDontSee($t->phone);
        $this->get('/teachers?experience=6-10')->assertDontSee('Zoya');
    }

    public function test_alerts_go_to_matching_teachers_with_credits_and_early_ones_first(): void
    {
        Notification::fake();
        $early = $this->teacher(['VII' => ['English']], [Plan::ADVANCE_ALERTS]);
        $normal = $this->teacher(['VII' => ['English']], []);
        $this->teacher(['VII' => ['Mathematics']], []);         // other subject
        $this->teacher(['VI' => ['English']], []);              // other class
        $this->teacher(['VII' => ['English']], [], used: 5);    // no credits left
        $this->teacher(['VII' => ['English']]);                 // no plan

        $this->post('/forms', ['student_name' => 'Hidden Name', 'phone' => '8123456789', 'gender_required' => 'Any',
            'teaching_mode' => 'Online', 'grade' => 'VII', 'subjects' => ['English']])->assertSessionHasNoErrors();

        Notification::assertCount(2);
        Notification::assertSentTo($early, NewEnquiry::class, fn ($n) => $n->delay === null);
        Notification::assertSentTo($normal, NewEnquiry::class, function ($n) use ($normal) {
            $text = view($n->toMail($normal)->view['text'], $n->toMail($normal)->viewData)->render();
            $this->assertStringNotContainsString('Hidden Name', $text);
            $this->assertStringNotContainsString('8123456789', $text);
            $this->assertTrue($n->shouldSend($normal, 'mail'));
            Enquiry::first()->update(['status' => 'Closed']);
            $this->assertFalse($n->shouldSend($normal, 'mail'));

            return $n->delay->gt(now()->addMinutes(14));
        });
    }

    public function test_forgot_password_changes_the_password_and_does_not_reveal_accounts(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'a@x.test']);
        $this->post('/forgot-password', ['email' => 'nobody@x.test'])->assertSessionHas('ok')->assertSessionHasNoErrors();
        $this->post('/forgot-password', ['email' => 'a@x.test'])->assertSessionHas('ok');

        Notification::assertCount(1);
        Notification::assertSentTo($user, ResetPassword::class, function ($n) use ($user) {
            $form = ['email' => 'a@x.test', 'password' => 'brand-new-1', 'password_confirmation' => 'brand-new-1'];
            $this->get('/reset-password/'.$n->token.'?email=a@x.test')->assertOk();
            $this->post('/reset-password', $form + ['token' => 'wrong'])->assertSessionHasErrors('email');
            $this->post('/reset-password', $form + ['token' => $n->token])->assertRedirect('/login');

            return Hash::check('brand-new-1', $user->fresh()->password);
        });
    }

    public function test_contact_message_and_tutor_request_reach_the_admin(): void
    {
        $t = $this->teacher(attributes: ['first_name' => 'Zoya']);
        $form = ['name' => 'Ravi', 'email' => 'r@x.test', 'message' => '<b>Hello</b> there'];
        $this->post('/contact', $form)->assertSessionHasNoErrors();
        $this->post('/contact', $form + ['teacher_id' => $t->id])->assertSessionHasErrors('phone');
        $this->post('/contact', $form + ['teacher_id' => $t->id, 'phone' => '99'])->assertSessionHasNoErrors();

        $this->actingAs($t->user)->get('/admin/messages')->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/admin/messages')
            ->assertOk()->assertSee('Zoya')->assertSee('<b>Hello</b> there'); // assertSee escapes: the tag must not be live
    }

    public function test_public_forms_are_rate_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/contact', [])->assertRedirect();
        }
        $this->post('/contact', [])->assertTooManyRequests();
    }
}
