<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\EnquiryView;
use App\Models\Plan;
use App\Models\Teacher;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

        return view('teacher.dashboard', [
            'teacher' => $teacher,
            'sub' => $teacher->activeSubscription(),
            'openLeads' => Enquiry::where('status', 'Open')->count(),
            'unlocked' => $teacher->enquiryViews()->count(),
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
            'sub' => $teacher->activeSubscription(),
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
            'payment_id' => 'TXN'.now()->format('YmdHis').Str::lower(Str::random(6)),
            'status' => 'Pending',
        ]);

        return redirect()->route('teacher.invoices')->with('ok', 'Plan request sent. It activates after admin approval.');
    }

    public function invoices(Request $request)
    {
        return view('teacher.invoices', [
            'transactions' => $this->teacher($request)->transactions()->with('plan')->latest()->get(),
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

    public function updateSettings(Request $request)
    {
        $teacher = $this->teacher($request);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'alternate_contact' => ['nullable', 'string', 'max:20'],
            'gender' => ['required', 'in:M,F,O'],
            'experience' => ['nullable', 'integer', 'min:0', 'max:60'],
            'qualifications' => ['nullable', 'string', 'max:255'],
            'expected_fees' => ['nullable', 'numeric', 'min:0'],
            'teaching_mode' => ['required', 'in:Online,Offline,Teacher Place,Institute'],
            'location' => ['nullable', 'string', 'max:255'],
            'permanent_address' => ['nullable', 'string', 'max:255'],
            'billing_address' => ['nullable', 'string', 'max:255'],
        ]);
        $data['vehicle_owned'] = $request->boolean('vehicle_owned');

        $teacher->update($data);

        return back()->with('ok', 'Profile saved.');
    }
}
