<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Subscription;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadUnlockTest extends TestCase
{
    use RefreshDatabase;

    private function teacherWithCredits(int $credits, string $email): Teacher
    {
        $t = Teacher::create(['first_name' => 'T', 'email' => $email, 'phone' => '1']);
        Subscription::create([
            'teacher_id' => $t->id, 'leads_total' => $credits, 'leads_used' => 0,
            'start_date' => now(), 'status' => 'active',
        ]);
        return $t;
    }

    private function enquiry(string $phone): Enquiry
    {
        return Enquiry::create(['student_name' => 'S', 'phone' => $phone, 'grade' => 'V']);
    }

    public function test_unlock_spends_one_credit_and_stops_when_out_of_credits(): void
    {
        $t = $this->teacherWithCredits(2, 'a@x.test');

        $this->assertNotNull($this->enquiry('1')->unlockFor($t));
        $this->assertNotNull($this->enquiry('2')->unlockFor($t));
        $this->assertNull($this->enquiry('3')->unlockFor($t)); // no credits left

        $sub = $t->activeSubscription();
        $this->assertSame(2, $sub->leads_used);
    }

    public function test_reopening_an_unlocked_lead_is_free(): void
    {
        $t = $this->teacherWithCredits(1, 'b@x.test');
        $e = $this->enquiry('1');
        $e->unlockFor($t);
        $this->assertNotNull($e->unlockFor($t)); // already unlocked, no extra credit
        $this->assertSame(1, $t->activeSubscription()->leads_used);
    }

    public function test_lead_closes_after_eight_teachers(): void
    {
        $e = $this->enquiry('9');
        for ($i = 1; $i <= 8; $i++) {
            $this->assertNotNull($e->unlockFor($this->teacherWithCredits(5, "t$i@x.test")));
        }
        $e->refresh();
        $this->assertSame('Closed', $e->status);
        $this->assertSame('Teacher Limit Reached', $e->close_reason);
        $this->assertSame(8, $e->views_count);

        $this->assertNull($e->unlockFor($this->teacherWithCredits(5, 'ninth@x.test')));
    }
}
