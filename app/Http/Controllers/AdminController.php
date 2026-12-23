<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\PaymentRequest;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Teacher;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $data = ['cards' => [], 'days' => null, 'months' => null, 'enquiries' => null, 'payments' => null, 'followUps' => null];

        // Everyone sees only the numbers their role lets them open.
        if ($user->can('teachers.list')) {
            $data['cards'][] = ['Teachers', Teacher::count(), Teacher::where('created_at', '>=', now()->startOfMonth())->count().' joined this month', 'users-one', 'blue', route('admin.teachers')];
        }
        if ($user->can('enquiries.list')) {
            $since = today()->subDays(13);
            $perDay = Enquiry::where('created_at', '>=', $since)->pluck('created_at')->countBy(fn ($d) => $d->toDateString());
            $data['days'] = collect(range(0, 13))->map(fn ($i) => $since->copy()->addDays($i))
                ->map(fn ($d) => [$d->format('j M'), $perDay[$d->toDateString()] ?? 0]);
            $data['cards'][] = ['Open Enquiries', Enquiry::where('status', 'Open')->count(), ($perDay[today()->toDateString()] ?? 0).' received today', 'chat', 'green', route('admin.enquiries')];
            $data['enquiries'] = Enquiry::latest()->limit(5)->get();
        }
        if ($user->can('my_clients.list')) {
            $mine = Teacher::clientOf($user);
            $data['followUps'] = (clone $mine)->with('latestFollowUp')->inPool()->limit(5)->get();
            $data['cards'][] = ['My Clients', $mine->count(), (clone $mine)->inPool()->count().' need a follow-up', 'users', 'purple', route('admin.clients.mine')];
        }
        if ($user->can('payment_verification.list')) {
            $pending = Transaction::with('teacher')->where('verification_status', 'Pending');
            $data['cards'][] = ['Payments to Verify', $pending->count(), '₹'.number_format((clone $pending)->sum('amount'), 2).' waiting', 'shield', 'yellow', route('admin.verification')];
            $data['payments'] = $pending->latest()->limit(5)->get();
        }
        if ($user->can('transactions.list')) {
            $first = now()->startOfMonth()->subMonths(5);
            $perMonth = Transaction::where('status', 'Completed')->where('created_at', '>=', $first)->get(['created_at', 'amount'])
                ->groupBy(fn ($t) => $t->created_at->format('Y-m'))->map->sum('amount');
            $data['months'] = collect(range(0, 5))->map(fn ($i) => $first->copy()->addMonths($i))
                ->map(fn ($m) => [$m->format('M Y'), (float) ($perMonth[$m->format('Y-m')] ?? 0)]);
            $data['cards'][] = ['Received This Month', '₹'.number_format($data['months']->last()[1]), Subscription::active()->count().' active plans', 'calculator', 'green', route('admin.transactions')];
        }

        return view('admin.dashboard', $data);
    }

    // ---- Teachers ----

    public function teachers(Request $request)
    {
        return view('admin.teachers', [
            'teachers' => Teacher::search($request->string('q')->trim()->value())->latest('id')->paginate(50)->withQueryString(),
        ]);
    }

    public function createTeacher()
    {
        return view('admin.teacher-create');
    }

    public function storeTeacher(Request $request)
    {
        $data = $this->teacherData($request);
        $password = $request->validate(['password' => ['required', 'string', 'min:8']])['password'];

        $teacher = DB::transaction(function () use ($data, $password) {
            $user = User::create(['name' => trim($data['first_name'].' '.($data['last_name'] ?? '')), 'email' => $data['email'], 'password' => $password, 'role' => 'teacher']);

            return Teacher::create(['user_id' => $user->id] + $data);
        });

        return redirect()->route('admin.teachers.edit', $teacher)->with('ok', 'Teacher created.');
    }

    public function editTeacher(Teacher $teacher)
    {
        return view('admin.teacher-edit', ['teacher' => $teacher, 'subscription' => $teacher->activeSubscription()]);
    }

    public function updateTeacher(Request $request, Teacher $teacher)
    {
        $data = $this->teacherData($request, $teacher);

        DB::transaction(function () use ($teacher, $data) {
            $teacher->update($data);
            $teacher->user?->update(['email' => $data['email'], 'name' => $teacher->fullName()]); // the login follows the profile
        });

        return redirect()->route('admin.teachers.edit', $teacher)->with('ok', 'Teacher updated.');
    }

    private function teacherData(Request $request, ?Teacher $teacher = null): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('teachers')->ignore($teacher), Rule::unique('users')->ignore($teacher?->user_id)],
            'phone' => ['required', 'string', 'max:20'],
            'alternate_contact' => ['nullable', 'string', 'max:20'],
            'gender' => ['required', 'in:M,F,O'],
            'date_of_birth' => ['nullable', 'date', 'after:1900-01-01', 'before:today'],
            'experience' => ['required', 'integer', 'min:0', 'max:60'],
            'qualifications' => ['nullable', 'string', 'max:255'],
            'expected_fees' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'vehicle_owned' => ['required', 'boolean'],
            'teaching_mode' => ['required', Rule::in(Teacher::MODES)],
            'location' => ['nullable', 'string', 'max:255'],
            'permanent_address' => ['nullable', 'string', 'max:255'],
            'current_address' => ['nullable', 'string', 'max:255'],
            'billing_address' => ['nullable', 'string', 'max:255'],
        ]);
    }

    public function classSubjects(Teacher $teacher)
    {
        return view('admin.teacher-subjects', ['teacher' => $teacher, 'picked' => $teacher->pickedSubjects()]);
    }

    public function updateClassSubjects(Request $request, Teacher $teacher)
    {
        $picked = Teacher::knownSubjects((array) $request->input('class_subjects', []));
        if (! $picked) {
            return back()->with('error', 'Please select at least one subject.');
        }
        $teacher->savePickedSubjects($picked);

        return redirect()->route('admin.teachers.edit', $teacher)->with('ok', 'Class and subjects updated.');
    }

    public function enquiryLogs(Teacher $teacher)
    {
        return view('admin.teacher-enquiries', [
            'teacher' => $teacher,
            'views' => $teacher->enquiryViews()->with('enquiry')->latest()->paginate(50),
        ]);
    }

    public function editPassword(Teacher $teacher)
    {
        return view('admin.password', ['name' => $teacher->fullName(), 'action' => route('admin.teachers.password.update', $teacher), 'back' => route('admin.teachers.edit', $teacher)]);
    }

    public function updatePassword(Request $request, Teacher $teacher)
    {
        $data = $request->validate(['password' => ['required', 'string', 'min:8', 'confirmed']]);
        if (! $teacher->user) {
            return back()->with('error', 'This teacher has no login account.');
        }
        $teacher->user->forceFill(['password' => $data['password'], 'remember_token' => Str::random(60)])->save();

        return redirect()->route('admin.teachers.edit', $teacher)->with('ok', 'Password changed.');
    }

    // ---- Enquiries (leads) ----

    public function enquiries()
    {
        return view('admin.enquiries', ['enquiries' => Enquiry::where('status', 'Open')->latest('id')->paginate(50), 'previous' => false]);
    }

    public function previousEnquiries()
    {
        return view('admin.enquiries', ['enquiries' => Enquiry::where('status', 'Closed')->latest('updated_at')->latest('id')->paginate(50), 'previous' => true]);
    }

    public function enquiryCreate()
    {
        return view('admin.enquiry-form', ['enquiry' => new Enquiry()]);
    }

    public function enquiryStore(Request $request)
    {
        Enquiry::create($this->enquiryData($request, new Enquiry()))->refresh()->alertTeachers();

        return redirect()->route('admin.enquiries')->with('ok', 'Enquiry created.');
    }

    public function enquiryEdit(Enquiry $enquiry)
    {
        return view('admin.enquiry-form', ['enquiry' => $enquiry]);
    }

    public function enquiryUpdate(Request $request, Enquiry $enquiry)
    {
        $enquiry->update($this->enquiryData($request, $enquiry));

        return redirect()->route($enquiry->status === 'Open' ? 'admin.enquiries' : 'admin.enquiries.previous')->with('ok', 'Enquiry updated.');
    }

    public function enquiryDestroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return back()->with('ok', 'Enquiry deleted.');
    }

    public function enquiryClose(Enquiry $enquiry)
    {
        if ($enquiry->status === 'Open') {
            $enquiry->update(['status' => 'Closed', 'close_reason' => 'Manually Closed']);
        }

        return back()->with('ok', 'Enquiry closed.');
    }

    /** Opens a closed enquiry again with a fresh count of teacher views. */
    public function enquiryRepost(Enquiry $enquiry)
    {
        if ($enquiry->status === 'Closed') {
            $enquiry->update(['status' => 'Open', 'close_reason' => null, 'views_count' => 0]);
            $enquiry->alertTeachers();
        }

        return back()->with('ok', 'Enquiry reposted.');
    }

    private function enquiryData(Request $request, Enquiry $enquiry): array
    {
        $rows = collect(config('teaching'));
        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'gender_required' => ['required', 'in:Male,Female,Any'],
            'location' => ['nullable', 'string', 'max:255'],
            'teaching_mode' => ['required', 'in:Online,Offline,Teacher Place,Institute'],
            'grade' => ['required', Rule::in([...$rows->flatMap(fn ($r) => $r['classes']), $enquiry->grade])],
            'subjects' => ['required', 'array', 'min:1'],
            'subjects.*' => ['string', 'max:100'],
            'sessions_per_month' => ['nullable', 'integer', 'min:0', 'max:60'],
            'budget' => ['nullable', 'string', 'max:60'],
            'start_date' => ['nullable', 'date'],
            'requirements' => ['nullable', 'string', 'max:2000'],
        ], ['subjects.required' => 'Please choose at least one subject.']);
        $data['sessions_per_month'] ??= 0;

        // Names must come from the class's own list; what the enquiry already had may stay.
        $known = $rows->first(fn ($r) => in_array($data['grade'], $r['classes'], true))['subjects'] ?? [];
        $chosen = array_values(array_intersect(array_unique($data['subjects']), [...$known, ...array_map('trim', explode(',', (string) $enquiry->subjects))]));
        if (! $chosen || strlen(implode(', ', $chosen)) > 1000) {
            throw ValidationException::withMessages(['subjects' => 'Please choose subjects from the list for this class.']);
        }
        $data['subjects'] = implode(', ', $chosen);

        return $data;
    }

    // ---- Messages and payment requests sent from the public site ----

    public function inbox()
    {
        return view('admin.inbox', [
            'messages' => ContactMessage::with('teacher')->latest()->paginate(20, pageName: 'messages'),
            'payments' => PaymentRequest::latest()->paginate(20, pageName: 'payments'),
        ]);
    }

    // ---- Transactions ----

    public function transactions(Request $request)
    {
        $now = now();
        $lastMonth = $now->copy()->startOfMonth()->subMonth();
        $cards = [];
        foreach ([
            ['🎯', 'Today ('.$now->format('M d, Y').')', today(), null],
            ['📉', 'Yesterday ('.$now->copy()->subDay()->format('M d, Y').')', today()->subDay(), today()],
            ['📈', 'This Week ('.$now->copy()->startOfWeek()->format('M d').' - '.$now->format('M d').')', $now->copy()->startOfWeek(), null],
            ['📅', 'This Month ('.$now->format('F Y').')', $now->copy()->startOfMonth(), null],
            ['📊', 'Last Month ('.$lastMonth->format('F Y').')', $lastMonth, $now->copy()->startOfMonth()],
            ['💰', 'Total Till Now', null, null],
        ] as [$icon, $label, $from, $to]) {
            $sum = Transaction::where('status', 'Completed')
                ->when($from, fn ($q) => $q->where('created_at', '>=', $from))->when($to, fn ($q) => $q->where('created_at', '<', $to))
                ->selectRaw('count(*) as n, coalesce(sum(amount), 0) as total')->first();
            $cards[] = [$icon, $label, $sum->n, $sum->total];
        }

        return view('admin.transactions', [
            'cards' => $cards,
            'counts' => Transaction::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
            'transactions' => $this->filtered($request, 'status', ['Completed', 'Pending', 'Failed'])->paginate(50)->withQueryString(),
        ]);
    }

    public function verification(Request $request)
    {
        $request->mergeIfMissing(['verification_status' => 'Pending']);

        return view('admin.verification', [
            'counts' => Transaction::selectRaw('verification_status, count(*) as n')->groupBy('verification_status')->pluck('n', 'verification_status'),
            'transactions' => $this->filtered($request, 'verification_status', ['Pending', 'Approved', 'Rejected'])->paginate(50)->withQueryString(),
        ]);
    }

    /** The filter box shared by Transactions and Transaction Verification. */
    private function filtered(Request $request, string $statusColumn, array $statuses): Builder
    {
        $f = $request->validate([
            $statusColumn => ['nullable', Rule::in($statuses)],
            'date_filter' => ['nullable', 'in:today,yesterday,this_week,this_month,last_month,this_year,custom'],
            'start_date' => ['nullable', 'date'], 'end_date' => ['nullable', 'date'],
            'min_amount' => ['nullable', 'numeric'], 'max_amount' => ['nullable', 'numeric'],
            'email' => ['nullable', 'string', 'max:255'],
        ]);
        [$from, $to] = match ($f['date_filter'] ?? null) {
            'today' => [today(), null],
            'yesterday' => [today()->subDay(), today()],
            'this_week' => [now()->startOfWeek(), null],
            'this_month' => [now()->startOfMonth(), null],
            'last_month' => [now()->startOfMonth()->subMonth(), now()->startOfMonth()],
            'this_year' => [now()->startOfYear(), null],
            'custom' => [isset($f['start_date']) ? Carbon::parse($f['start_date'])->startOfDay() : null, isset($f['end_date']) ? Carbon::parse($f['end_date'])->addDay()->startOfDay() : null],
            default => [null, null],
        };

        return Transaction::with(['teacher', 'assignedTo'])
            ->when($f[$statusColumn] ?? null, fn ($q, $v) => $q->where($statusColumn, $v))
            ->when($from, fn ($q) => $q->where('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('created_at', '<', $to))
            ->when(isset($f['min_amount']), fn ($q) => $q->where('amount', '>=', $f['min_amount']))
            ->when(isset($f['max_amount']), fn ($q) => $q->where('amount', '<=', $f['max_amount']))
            ->when($f['email'] ?? null, fn ($q, $v) => $q->whereLike('email', "%$v%"))
            ->latest()->latest('id');
    }

    public function approve(Transaction $transaction)
    {
        return $transaction->approve()
            ? back()->with('ok', 'Payment approved.')
            : back()->with('error', 'This payment has already been checked.');
    }

    public function reject(Transaction $transaction)
    {
        $done = Transaction::whereKey($transaction->id)->where('verification_status', 'Pending')->where('status', '!=', 'Completed')
            ->update(['status' => 'Failed', 'verification_status' => 'Rejected']);

        return $done ? back()->with('ok', 'Payment rejected.') : back()->with('error', 'This payment has already been checked.');
    }

    public function editTransaction(Transaction $transaction)
    {
        return view('admin.transaction-edit', ['t' => $transaction, 'plans' => Plan::orderBy('price')->get(), 'staff' => $this->staffOptions($transaction)]);
    }

    public function updateTransaction(Request $request, Transaction $transaction)
    {
        if ($transaction->verification_status !== 'Pending') {
            return back()->with('error', 'A checked payment cannot be changed.');
        }
        $transaction->update($this->transactionData($request, $transaction));

        return redirect()->route('admin.verification')->with('ok', 'Payment updated.');
    }

    // ---- One teacher's transactions ----

    public function teacherTransactions(Request $request, Teacher $teacher)
    {
        $q = $request->string('q')->trim()->value();

        return view('admin.teacher-transactions', [
            'teacher' => $teacher,
            'staff' => $this->staffOptions(),
            'transactions' => $teacher->transactions()->with('assignedTo')
                ->when($q, fn ($w) => $w->where(fn ($x) => $x->whereLike('payment_id', "%$q%")->orWhereLike('plan_label', "%$q%")->orWhereLike('email', "%$q%")->orWhereLike('status', "%$q%")))
                ->latest('id')->paginate(50)->withQueryString(),
        ]);
    }

    public function createTransaction(Teacher $teacher)
    {
        return view('admin.transaction-create', ['teacher' => $teacher, 'plans' => Plan::where('is_active', true)->orderBy('price')->get()]);
    }

    public function storeTransaction(Request $request, Teacher $teacher)
    {
        $teacher->transactions()->create($this->transactionData($request) + [
            'payment_id' => Transaction::newPaymentId('MANUAL-'), 'assigned_to' => $request->user()->id, 'status' => 'Pending',
        ]);

        return redirect()->route('admin.teachers.transactions', $teacher)->with('ok', 'Transaction created. The plan starts after it is approved in Transaction Verification.');
    }

    public function assignTransaction(Request $request, Transaction $transaction)
    {
        $transaction->update($request->validate(['assigned_to' => ['nullable', Rule::in($this->staffOptions($transaction)->keys())]]));

        return back()->with('ok', 'Assignment saved.');
    }

    private function transactionData(Request $request, ?Transaction $transaction = null): array
    {
        $data = $request->validate([
            'plan_id' => [$transaction && ! $transaction->plan_id ? 'nullable' : 'required', 'exists:plans,id'], // custom offers have no plan
            'amount' => ['required', 'numeric', 'min:0', 'max:10000000'],
            'email' => ['required', 'email', 'max:255'],
            'contact_limit' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:'.($request->filled('start_date') ? 'start_date' : 'today')],
        ] + ($transaction ? ['assigned_to' => ['nullable', Rule::in($this->staffOptions($transaction)->keys())]] : []));
        if ($data['plan_id'] ?? null) {
            $data['plan_label'] = Plan::find($data['plan_id'])->name;
        }

        return $data;
    }

    /** id => name of everyone a payment can be assigned to, plus whoever has it now. */
    private function staffOptions(?Transaction $transaction = null)
    {
        return User::withTrashed()->where(fn ($q) => $q->whereIn('role', ['admin', 'staff'])->where('status', 'Active')->whereNull('deleted_at'))
            ->when($transaction?->assigned_to, fn ($q, $id) => $q->orWhere('id', $id))->orderBy('name')->pluck('name', 'id');
    }

    // ---- Plans ----

    public function plans()
    {
        return view('admin.plans', ['plans' => Plan::orderBy('price')->get()]);
    }

    public function updatePlan(Request $request, Plan $plan)
    {
        $data = $request->validate([
            'students' => ['required', 'integer', 'min:1'],
            'validity_days' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        $plan->update($data);

        return back()->with('ok', "{$plan->name} updated.");
    }

    /** Teacher-uploaded document (private disk). Admin only, via the admin route group. */
    public function downloadDocument(\App\Models\TeacherDocument $document)
    {
        return \Illuminate\Support\Facades\Storage::disk('local')->download($document->path, $document->original_name);
    }
}
