<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\FollowUp;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Teacher;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\PlainMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminCrmTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Teacher $teacher;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $u = User::factory()->create(['email' => 'tutor@example.com']);
        $this->teacher = Teacher::create(['user_id' => $u->id, 'first_name' => 'Tina', 'email' => $u->email, 'phone' => '9000000000', 'subjects' => 'English', 'classes' => 'Class VI–VIII']);
        $this->actingAs($this->admin);
    }

    private function staff(array $permissions, array $user = []): User
    {
        $staff = User::factory()->create($user + ['role' => 'staff']);
        $staff->roles()->attach(Role::create(['name' => 'R'.$staff->id, 'permissions' => $permissions]));

        return $staff;
    }

    public function test_teacher_pages_and_buttons_work(): void
    {
        $t = $this->teacher;
        $plan = Plan::create(['name' => 'Gold plan', 'students' => 30, 'validity_days' => 180, 'price' => 7670]);
        foreach (['edit', 'class-subjects', 'transactions', 'transactions/create', 'enquiry-logs', 'change-password', 'follow-ups', 'follow-ups?history=1'] as $page) {
            $this->get("/admin/teachers/{$t->id}/$page")->assertOk();
        }

        $form = ['first_name' => 'Tina', 'last_name' => 'Roy', 'email' => 'tina@example.com', 'phone' => '9000000000', 'gender' => 'F', 'experience' => 3, 'expected_fees' => 500, 'vehicle_owned' => 1, 'teaching_mode' => 'Online'];
        $this->put("/admin/teachers/{$t->id}", $form)->assertSessionHasNoErrors();
        $this->assertSame('tina@example.com', $t->user->fresh()->email); // login follows the profile
        $this->put("/admin/teachers/{$t->id}", ['email' => $this->admin->email] + $form)->assertSessionHasErrors('email');

        $this->put("/admin/teachers/{$t->id}/class-subjects", ['class_subjects' => ['VII' => ['English', 'Not A Subject']]]);
        $this->assertSame(['VII' => ['English']], $t->fresh()->class_subjects);

        $this->put("/admin/teachers/{$t->id}/change-password", ['password' => 'new-pass-1', 'password_confirmation' => 'new-pass-1'])->assertSessionHasNoErrors();
        $this->post('/logout');
        $this->post('/login', ['email' => 'tina@example.com', 'password' => 'new-pass-1'])->assertRedirect('/app');
        $this->actingAs($this->admin)->get('/admin/recent-logins?q=tina')->assertSee('Tina Roy');

        $this->post('/admin/teachers', ['email' => 'second@example.com', 'password' => 'demo-pass-1'] + $form)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'second@example.com', 'role' => 'teacher']);

        // Manual payment: waits for verification, then starts with its own contact limit. Never twice.
        $this->post("/admin/teachers/{$t->id}/transactions", ['plan_id' => $plan->id, 'amount' => 7000, 'email' => 'tina@example.com', 'contact_limit' => 12])->assertSessionHasNoErrors();
        $tx = Transaction::firstOrFail();
        $this->assertNull($t->activeSubscription());
        $this->get('/admin/payment-verification')->assertSee($tx->payment_id);
        $this->get("/admin/payment-verification/{$tx->id}/edit")->assertOk();
        $this->post("/admin/transactions/{$tx->id}/approve");
        $this->post("/admin/transactions/{$tx->id}/approve");
        $this->post("/admin/transactions/{$tx->id}/reject");
        $this->assertSame([1, 12], [$t->subscriptions()->count(), $t->activeSubscription()->leads_total]);
        $this->assertSame('Completed', $tx->fresh()->status);
        $this->get('/admin/transactions?status=Completed&date_filter=today&min_amount=6000')->assertSee($tx->payment_id);
        $this->get('/admin/transactions?max_amount=10')->assertDontSee($tx->payment_id);
    }

    public function test_plan_offers_and_manual_enquiry_are_emailed(): void
    {
        Notification::fake();
        $url = "/admin/teachers/{$this->teacher->id}";
        $this->post("$url/send-plan", ['offer' => 'custom', 'custom_plan_name' => 'Special', 'custom_leads' => 15, 'custom_price' => 2500, 'custom_days' => 30])->assertSessionHasNoErrors();
        $this->post("$url/send-enquiry", ['student_name' => 'Parent', 'subject' => 'Maths', 'class_name' => 'VII', 'mode' => 'Online', 'budget' => '3000'])->assertSessionHasNoErrors();
        Notification::assertSentToTimes($this->teacher, PlainMail::class, 2);
        Notification::assertSentTo($this->teacher, PlainMail::class, fn ($n) => str_contains(view($n->view, $n->data + ['teacher' => $this->teacher])->render(), 'Hello Tina'));

        $this->post('/admin/transactions/'.Transaction::firstOrFail()->id.'/approve');
        $sub = $this->teacher->activeSubscription();
        $this->assertSame(['Special', 15, today()->addDays(30)->toDateString()], [$sub->label(), $sub->leads_total, $sub->end_date->toDateString()]);
    }

    public function test_clients_move_between_my_active_and_previous(): void
    {
        $url = "/admin/teachers/{$this->teacher->id}/follow-ups";
        $this->post($url, ['status' => 'Interested', 'remarks' => 'Call later'])->assertSessionHasNoErrors();
        $this->post($url, ['status' => 'Nonsense'])->assertSessionHasErrors('status');
        $this->get('/admin/my-clients')->assertSee('Tina');
        $this->get('/admin/previous-clients')->assertDontSee('Tina');

        FollowUp::query()->update(['updated_at' => now()->subDays(8)]);
        $this->get('/admin/my-clients')->assertDontSee('Tina');
        $this->get('/admin/previous-clients')->assertSee('8 days');
        $this->get('/admin')->assertSee('Follow up again')->assertSee('Tina');

        $this->put('/admin/follow-ups/'.FollowUp::first()->id, ['status' => 'Received Amount']);
        $this->get('/admin/active-clients')->assertSee('Tina');
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/admin/active-clients')->assertDontSee('Tina');
    }

    public function test_enquiry_is_created_closed_and_reposted(): void
    {
        $form = ['student_name' => 'Sam', 'phone' => '9', 'gender_required' => 'Any', 'teaching_mode' => 'Online', 'grade' => 'VII', 'subjects' => ['English', 'Hindi', 'Not A Subject']];
        $this->post('/admin/enquiries', $form)->assertSessionHasNoErrors();
        $e = Enquiry::firstOrFail();
        $this->assertSame('English, Hindi', $e->subjects);
        $this->post('/admin/enquiries', ['subjects' => ['Not A Subject']] + $form)->assertSessionHasErrors('subjects');
        $this->post('/admin/enquiries', ['grade' => 'Class 99'] + $form)->assertSessionHasErrors('grade');

        $e->update(['views_count' => 3]);
        $this->post("/admin/enquiries/{$e->id}/close");
        $this->get('/admin/enquiries')->assertDontSee('Sam');
        $this->get('/admin/enquiries/previous')->assertSee('Sam')->assertSee('Manually Closed');
        $this->put("/admin/enquiries/{$e->id}", $form);
        $this->assertSame('Closed', $e->fresh()->status); // editing does not reopen it
        $this->post("/admin/enquiries/{$e->id}/repost");
        $this->assertSame(['Open', 0, null], array_values($e->fresh()->only(['status', 'views_count', 'close_reason'])));
    }

    public function test_staff_see_only_what_their_role_allows(): void
    {
        $staff = $this->staff(['teachers.show', 'teachers.list', 'staff.list', 'staff.create', 'staff.edit', 'staff.delete']);
        $this->actingAs($staff);

        $this->get('/admin')->assertOk()->assertSee('Teachers')->assertDontSee('Payments to Verify');
        $this->get('/admin/teachers')->assertOk()->assertDontSee('Send Plan');
        $this->get('/admin/staff')->assertOk();
        foreach (["/admin/teachers/{$this->teacher->id}/edit", '/admin/transactions', '/admin/payment-verification', '/admin/messages', '/admin/plans', '/admin/staff/create', '/admin/roles/create', "/admin/staff/{$this->admin->id}/change-password"] as $url) {
            $this->get($url)->assertForbidden();
        }
        // Nobody can promote themselves, even with the staff boxes ticked in a role.
        $this->put('/admin/roles/'.$staff->roles->first()->id, ['name' => 'x', 'permissions' => ['transactions.list']])->assertForbidden();

        $staff->roles->first()->update(['is_active' => false]);
        $this->actingAs($staff->fresh())->get('/admin/teachers')->assertForbidden();
    }

    public function test_admin_manages_staff_and_roles(): void
    {
        $this->post('/admin/roles', ['name' => 'Sales', 'is_active' => 1, 'permissions' => ['teachers.list']])->assertSessionHasNoErrors();
        $this->post('/admin/roles', ['name' => 'Bad', 'permissions' => ['everything']])->assertSessionHasErrors('permissions.0');
        $role = Role::firstOrFail();
        $form = ['username' => 'ravi_k', 'email' => 'ravi@example.com', 'name' => 'Ravi', 'phone' => '9', 'department' => 'Sales', 'status' => 'Active', 'roles' => [$role->id]];
        $this->post('/admin/staff', $form + ['password' => 'demo-pass-1', 'password_confirmation' => 'demo-pass-1', 'role' => 'admin'])->assertSessionHasNoErrors();
        $ravi = User::where('username', 'ravi_k')->firstOrFail();
        $this->assertSame('staff', $ravi->role);
        foreach (["/admin/staff/{$ravi->id}", "/admin/staff/{$ravi->id}/edit", "/admin/roles/{$role->id}", "/admin/roles/{$role->id}/edit", '/admin/staff?q=ravi&department=sal&status=Active'] as $url) {
            $this->get($url)->assertOk()->assertSee('Sales');
        }
        $this->get("/admin/staff/{$this->teacher->user_id}")->assertNotFound(); // teachers are not staff

        $this->post('/logout');
        $this->post('/login', ['email' => 'ravi_k', 'password' => 'demo-pass-1'])->assertRedirect('/admin');
        $this->post('/logout');

        $this->actingAs($this->admin)->put("/admin/staff/{$ravi->id}/status", ['status' => 'Suspended']);
        $this->post('/logout');
        $this->post('/login', ['email' => 'ravi_k', 'password' => 'demo-pass-1'])->assertSessionHasErrors('email');
        $this->actingAs($ravi->fresh())->get('/admin')->assertForbidden();

        $this->actingAs($this->admin)->delete("/admin/staff/{$ravi->id}");
        $this->assertSoftDeleted($ravi);
        $this->get('/admin/staff')->assertDontSee('ravi@example.com');
        $this->get('/admin/staff?deleted=1')->assertSee('ravi@example.com');
        $this->post("/admin/staff/{$ravi->id}/restore");
        $this->assertNotSoftDeleted($ravi);
        $this->delete("/admin/staff/{$this->admin->id}");
        $this->assertNotSoftDeleted($this->admin); // a full admin cannot be removed
    }
}
