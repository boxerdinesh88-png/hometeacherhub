<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Plan;
use App\Models\Teacher;
use App\Models\Transaction;
use App\Notifications\PlainMail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Sales side of the admin panel: a teacher becomes a "client" with the first follow-up. */
class ClientController extends Controller
{
    public function recentLogins(Request $request)
    {
        $q = $request->string('q')->trim()->value();

        return view('admin.logins', [
            'teachers' => Teacher::search($q)->join('users', 'users.id', '=', 'teachers.user_id')->whereNotNull('users.last_login_at')
                ->select('teachers.*', 'users.last_login_at')->withCasts(['last_login_at' => 'datetime'])
                ->orderByDesc('users.last_login_at')->paginate(50)->withQueryString(),
        ]);
    }

    public function mine(Request $request)
    {
        // Clients left alone for a week move to the common pool.
        $ids = Teacher::inPool()->select('teachers.id');

        return $this->clients($request, 'mine', Teacher::clientOf($request->user())->whereNotIn('teachers.id', $ids), FollowUp::STATUSES);
    }

    public function previous(Request $request)
    {
        return $this->clients($request, 'previous', Teacher::inPool(), FollowUp::POOL_STATUSES);
    }

    public function active(Request $request)
    {
        return $this->clients($request, 'active', Teacher::clientOf($request->user())
            ->whereHas('latestFollowUp', fn ($f) => $f->where('follow_ups.status', 'Received Amount')), []);
    }

    private function clients(Request $request, string $page, Builder $query, array $statuses)
    {
        $status = in_array($request->query('status'), $statuses, true) ? $request->query('status') : null;

        return view('admin.clients', [
            'page' => $page,
            'statuses' => $statuses,
            'teachers' => $query->search($request->string('q')->trim()->value())
                ->when($status, fn ($q) => $q->whereHas('latestFollowUp', fn ($f) => $f->where('follow_ups.status', $status)))
                ->with('latestFollowUp')->withCount('followUps')->latest('teachers.id')->paginate(50)->withQueryString(),
        ]);
    }

    /** The full page, or only the history rows for the popup. */
    public function followUps(Request $request, Teacher $teacher)
    {
        $data = ['teacher' => $teacher, 'followUps' => $teacher->followUps()->with(['staff', 'plan'])->latest('id')->get()];

        return view($request->boolean('history') ? 'admin.partials.follow-up-history' : 'admin.follow-ups', $data);
    }

    public function storeFollowUp(Request $request, Teacher $teacher)
    {
        $teacher->followUps()->create($this->followUpData($request) + ['user_id' => $request->user()->id]);

        return back()->with('ok', 'Follow up created.');
    }

    public function updateFollowUp(Request $request, FollowUp $followUp)
    {
        $followUp->fill($this->followUpData($request))->touch(); // saving counts as an update even if nothing changed

        return back()->with('ok', 'Follow up updated.');
    }

    public function destroyFollowUp(FollowUp $followUp)
    {
        $followUp->delete();

        return back()->with('ok', 'Follow up deleted.');
    }

    private function followUpData(Request $request): array
    {
        return $request->validate([
            'status' => ['required', Rule::in(FollowUp::STATUSES)],
            'remarks' => ['nullable', 'string', 'max:2000'],
            'plan_id' => ['nullable', 'exists:plans,id'],
            'amount' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
        ]);
    }

    public function sendPlan(Request $request, Teacher $teacher)
    {
        $custom = $request->input('offer') === 'custom';
        $data = $request->validate($custom ? [
            'custom_plan_name' => ['required', 'string', 'max:100'],
            'custom_leads' => ['required', 'integer', 'min:1', 'max:100000'],
            'custom_price' => ['required', 'numeric', 'min:1', 'max:10000000'],
            'custom_days' => ['required', 'integer', 'min:1', 'max:3650'],
        ] : ['plan_id' => ['required', Rule::exists('plans', 'id')->where('is_active', true)]]);

        if ($custom) {
            // Saved as a waiting payment, so the offer starts when the payment is approved.
            $teacher->transactions()->create([
                'email' => $teacher->email, 'amount' => $data['custom_price'], 'plan_label' => $data['custom_plan_name'],
                'contact_limit' => $data['custom_leads'], 'validity_days' => $data['custom_days'],
                'payment_id' => Transaction::newPaymentId('OFFER-'), 'status' => 'Pending', 'assigned_to' => $request->user()->id,
            ]);
            $offer = ['name' => $data['custom_plan_name'], 'leads' => $data['custom_leads'], 'days' => $data['custom_days'], 'price' => $data['custom_price']];
        } else {
            $plan = Plan::find($data['plan_id']);
            $offer = ['name' => $plan->name, 'leads' => $plan->students, 'days' => $plan->validity_days, 'price' => $plan->price];
        }
        $teacher->notify(new PlainMail('Your '.config('app.name').' plan: '.$offer['name'], 'mail.plan-offer', $offer + ['custom' => $custom]));

        return back()->with('ok', 'Plan sent to '.$teacher->email.'.');
    }

    public function sendEnquiry(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:120'],
            'subject' => ['required', 'string', 'max:200'],
            'class_name' => ['required', 'string', 'max:60'],
            'mode' => ['required', 'in:Online,Offline,Hybrid'],
            'location' => ['nullable', 'string', 'max:255'],
            'budget' => ['required', 'string', 'max:60'],
            'urgency_line' => ['nullable', 'string', 'max:200'],
        ]);
        $teacher->notify(new PlainMail("New enquiry: {$data['subject']}, {$data['class_name']}", 'mail.manual-enquiry', ['e' => $data]));

        return back()->with('ok', 'Enquiry email sent to '.$teacher->email.'.');
    }
}
