<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function teacherUser(): User
    {
        $u = User::factory()->create(['role' => 'teacher']);
        Teacher::create(['user_id' => $u->id, 'first_name' => 'T', 'email' => $u->email, 'phone' => '1']);
        return $u;
    }

    public function test_public_pages_load(): void
    {
        foreach (['/', '/forms', '/tutor-register', '/login', '/teachers', '/students', '/payonline', '/about', '/testimonials',
            '/contact', '/sitemap', '/privacy', '/terms', '/refund', '/policies/paid-subscriber', '/policies/cookie',
            '/policies/disclaimer', '/policies/copyright', '/forgot-password'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/app')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_teacher_pages_load_and_admin_is_blocked_for_teacher(): void
    {
        $user = $this->teacherUser();
        $this->actingAs($user);

        foreach (['/app', '/app/leads', '/app/applied', '/app/plans', '/app/invoices', '/app/settings', '/app/fees'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin')->assertForbidden();
    }

    public function test_admin_pages_load_and_teacher_area_is_blocked_for_admin(): void
    {
        $this->actingAs($this->admin());

        foreach (['/admin', '/admin/teachers', '/admin/enquiries', '/admin/enquiries/create', '/admin/transactions', '/admin/plans', '/admin/messages', '/admin/recent-logins',
            '/admin/my-clients', '/admin/previous-clients', '/admin/active-clients', '/admin/teachers/create', '/admin/enquiries/previous', '/admin/staff', '/admin/staff/create',
            '/admin/roles', '/admin/roles/create', '/admin/payment-verification'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/app')->assertForbidden(); // admin has no teacher profile
    }

    public function test_public_enquiry_form_creates_a_lead(): void
    {
        $this->post('/forms', [
            'student_name' => 'Test Student', 'phone' => '9999999999', 'gender_required' => 'Any',
            'teaching_mode' => 'Online', 'grade' => 'VII', 'subjects' => ['English', 'Hindi'],
        ])->assertRedirect('/forms');

        $this->assertDatabaseHas('enquiries', ['student_name' => 'Test Student', 'status' => 'Open', 'subjects' => 'English, Hindi']);
    }

    public function test_teacher_can_unlock_a_lead_from_the_page(): void
    {
        $user = $this->teacherUser();
        $teacher = $user->teacher;
        $teacher->subscriptions()->create([
            'leads_total' => 3, 'leads_used' => 0, 'start_date' => now(), 'status' => 'active',
        ]);
        $lead = Enquiry::create(['student_name' => 'S', 'phone' => '1', 'grade' => 'V']);

        $this->actingAs($user)->post("/app/leads/{$lead->id}/unlock")->assertRedirect('/app/applied');
        $this->assertDatabaseHas('enquiry_views', ['enquiry_id' => $lead->id, 'teacher_id' => $teacher->id]);
    }
}
