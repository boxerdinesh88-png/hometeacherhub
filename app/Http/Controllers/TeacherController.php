<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\Plan;
use App\Models\Teacher;
use App\Models\Transaction;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TeacherController extends Controller
{
    /** The logged-in user's teacher profile. Admins have none, so they get 403 here. */
    private function teacher(Request $request): Teacher
    {
        return $request->user()->teacher ?? abort(403, 'Teacher profile not found.');
    }

    public function dashboard(Request $request)
    {
        $teacher = $this->teacher($request);

        $opened = $teacher->enquiryViews()->pluck('created_at');
        $between = fn ($from, $to) => $opened->filter(fn ($d) => $d->between($from, $to))->count();
        $thisMonth = $between(now()->startOfMonth(), now()->endOfMonth());
        $lastMonth = $between(now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth());

        $monthly = $weekly = $daily = [];
        foreach (range(0, 11) as $i) {
            $m = now()->startOfYear()->addMonths($i);
            $monthly[$m->format('M')] = $between($m, $m->copy()->endOfMonth());
        }
        foreach (range(7, 0) as $i) {
            $w = now()->subWeeks($i)->startOfWeek();
            $weekly[$w->format('j M')] = $between($w, $w->copy()->endOfWeek());
        }
        foreach (range(6, 0) as $i) {
            $d = now()->subDays($i)->startOfDay();
            $daily[$d->format('D')] = $between($d, $d->copy()->endOfDay());
        }

        return view('teacher.dashboard', [
            'total' => (int) $teacher->activeSubscriptions()->sum('leads_total'),
            'used' => (int) $teacher->activeSubscriptions()->sum('leads_used'),
            'opened' => $opened->count(),
            'thisMonth' => $thisMonth,
            'change' => $lastMonth ? round(($thisMonth - $lastMonth) / $lastMonth * 100) : null,
            'charts' => ['Monthly' => $monthly, 'Weekly' => $weekly, 'Daily' => $daily],
            'recent' => $teacher->enquiryViews()->with('enquiry')->latest()->take(5)->get(),
        ]);
    }

    public function leads(Request $request)
    {
        $teacher = $this->teacher($request);

        $leads = Enquiry::where('status', 'Open')->latest()->paginate(20);
        $unlockedIds = $teacher->enquiryViews()->pluck('enquiry_id')->all();

        return view('teacher.leads', [
            'leads' => $leads,
            'unlockedIds' => $unlockedIds,
            'remaining' => $teacher->activeSubscriptions()->get()->sum->leadsRemaining(),
        ]);
    }

    /** "View Contact": spends one lead credit (see Enquiry::unlockFor). */
    public function unlock(Request $request, Enquiry $enquiry)
    {
        $view = $enquiry->unlockFor($this->teacher($request));

        if (! $view) {
            return back()->with('error', 'This lead cannot be unlocked: no credits left, no active plan, or the lead is closed.');
        }

        return redirect()->route('teacher.applied')->with('ok', 'Contact unlocked.');
    }

    public function applied(Request $request)
    {
        $views = $this->teacher($request)->enquiryViews()->with('enquiry')->latest()->paginate(20);

        return view('teacher.applied', ['views' => $views]);
    }

    public function plans()
    {
        return view('teacher.plans', ['plans' => Plan::where('is_active', true)->orderBy('price')->get()]);
    }

    /** "Select Plan": creates a pending payment; admin approves it in the CRM. */
    public function choosePlan(Request $request, Plan $plan)
    {
        $teacher = $this->teacher($request);

        Transaction::create([
            'teacher_id' => $teacher->id,
            'plan_id' => $plan->id,
            'email' => $teacher->email,
            'amount' => $plan->price,
            'plan_label' => $plan->name,
            'payment_id' => Transaction::newPaymentId('TXN'),
            'status' => 'Pending',
        ]);

        return redirect()->route('teacher.invoices')->with('ok', 'Plan request sent. It activates after admin approval.');
    }

    public function invoices(Request $request)
    {
        $teacher = $this->teacher($request);

        return view('teacher.invoices', [
            'teacher' => $teacher,
            'transactions' => $teacher->transactions()->with('plan')->latest()->get(),
        ]);
    }

    /** Invoice PDF. Only the teacher's own approved payments. */
    public function invoice(Request $request, int $id)
    {
        $teacher = $this->teacher($request);

        $t = $teacher->transactions()->with('plan')->where('status', 'Completed')->findOrFail($id);

        $pdf = new Dompdf;
        $pdf->loadHtml(view('teacher.invoice', ['teacher' => $teacher, 't' => $t])->render());
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"invoice-{$t->id}.pdf\"",
        ]);
    }

    public function fees()
    {
        return view('teacher.fees');
    }

    public function settings(Request $request)
    {
        return view('teacher.settings', ['teacher' => $this->teacher($request)]);
    }

    /** Each settings tab is its own form; "section" says which one was saved. */
    public function updateSettings(Request $request)
    {
        $teacher = $this->teacher($request);
        $section = $request->validate(['section' => ['required', 'in:personal,professional,subjects']])['section'];

        match ($section) {
            'personal' => $this->savePersonal($request, $teacher),
            'professional' => $this->saveProfessional($request, $teacher),
            'subjects' => $this->saveSubjects($request, $teacher),
        };

        return back()->with(['ok' => 'Profile saved.', 'section' => $section]);
    }

    private function savePersonal(Request $request, Teacher $teacher): void
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($teacher->user_id),
                Rule::unique('teachers', 'email')->ignore($teacher->id)],
            'phone' => ['required', 'string', 'max:20'],
            'alternate_contact' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
        ]);

        // The email is also the login id, so both rows must change together.
        DB::transaction(function () use ($teacher, $data) {
            $teacher->update($data);
            $teacher->user->update(['email' => $data['email'], 'name' => $teacher->fullName()]);
        });
    }

    private function saveProfessional(Request $request, Teacher $teacher): void
    {
        $teacher->update($request->validate([
            'gender' => ['required', 'in:M,F,O'],
            'experience' => ['required', 'integer', 'min:0', 'max:60'],
            'qualifications' => ['nullable', 'string', 'max:255'],
            'expected_fees' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'teaching_mode' => ['required', Rule::in(Teacher::MODES)],
            'vehicle_owned' => ['required', 'boolean'],
            'location' => ['nullable', 'string', 'max:255'],
            'permanent_address' => ['nullable', 'string', 'max:255'],
            'current_address' => ['nullable', 'string', 'max:255'],
            'billing_address' => ['nullable', 'string', 'max:255'],
        ]));
    }

    private function saveSubjects(Request $request, Teacher $teacher): void
    {
        $input = $request->validate(['class_subjects' => ['nullable', 'array']])['class_subjects'] ?? [];

        $picked = Teacher::knownSubjects($input);

        if (! $picked) {
            throw ValidationException::withMessages(['class_subjects' => 'Select at least one subject.']);
        }

        $teacher->savePickedSubjects($picked);
    }
}
