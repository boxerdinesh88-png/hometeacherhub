<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Teacher;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_selects_plan_then_admin_approval_activates_subscription(): void
    {
        $plan = Plan::create(['name' => 'Gold plan', 'students' => 30, 'validity_days' => 180, 'price' => 7670]);

        $tUser = User::factory()->create(['role' => 'teacher']);
        $teacher = Teacher::create(['user_id' => $tUser->id, 'first_name' => 'T', 'email' => $tUser->email, 'phone' => '1']);

        // Teacher picks a plan -> pending payment, no subscription yet.
        $this->actingAs($tUser)->post("/app/plans/{$plan->id}")->assertRedirect('/app/invoices');
        $tx = Transaction::where('teacher_id', $teacher->id)->firstOrFail();
        $this->assertSame('Pending', $tx->status);
        $this->assertDatabaseCount('subscriptions', 0);

        // Admin approves -> completed, subscription active with plan's lead quota.
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post("/admin/transactions/{$tx->id}/approve")->assertRedirect();

        $this->assertSame('Completed', $tx->fresh()->status);
        $sub = Subscription::where('teacher_id', $teacher->id)->firstOrFail();
        $this->assertSame('active', $sub->status);
        $this->assertSame(30, $sub->leads_total);
        $this->assertSame(0, $sub->leads_used);

        // Approving again must not create a second subscription.
        $this->actingAs($admin)->post("/admin/transactions/{$tx->id}/approve");
        $this->assertDatabaseCount('subscriptions', 1);
    }
}
