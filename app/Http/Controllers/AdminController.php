<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Teacher;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'teachers' => Teacher::count(),
            'openEnquiries' => Enquiry::where('status', 'Open')->count(),
            'pendingTransactions' => Transaction::where('status', 'Pending')->count(),
            'activeSubscriptions' => Subscription::where('status', 'active')->count(),
        ]);
    }

    // ---- Teachers ----

    public function teachers(Request $request)
    {
        $teachers = Teacher::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('first_name', 'like', "%$s%")->orWhere('last_name', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.teachers', ['teachers' => $teachers]);
    }

    public function editTeacher(Teacher $teacher)
    {
        return view('admin.teacher-edit', ['teacher' => $teacher]);
    }

    public function updateTeacher(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'alternate_contact' => ['nullable', 'string', 'max:20'],
            'gender' => ['required', 'in:M,F,O'],
            'experience' => ['nullable', 'integer', 'min:0', 'max:60'],
            'qualifications' => ['nullable', 'string', 'max:255'],
            'expected_fees' => ['nullable', 'numeric', 'min:0'],
            'vehicle_owned' => ['nullable', 'boolean'],
            'teaching_mode' => ['required', 'in:Online,Offline,Teacher Place,Institute'],
            'location' => ['nullable', 'string', 'max:255'],
            'permanent_address' => ['nullable', 'string', 'max:255'],
            'billing_address' => ['nullable', 'string', 'max:255'],
        ]);
        $data['vehicle_owned'] = $request->boolean('vehicle_owned');

        $teacher->update($data);

        return redirect()->route('admin.teachers.edit', $teacher)->with('ok', 'Teacher updated.');
    }

    // ---- Enquiries (leads) ----

    public function enquiries()
    {
        return view('admin.enquiries', [
            'enquiries' => Enquiry::latest()->paginate(25),
        ]);
    }

    public function enquiryCreate()
    {
        return view('admin.enquiry-form', ['enquiry' => new Enquiry()]);
    }

    public function enquiryStore(Request $request)
    {
        Enquiry::create($this->enquiryData($request));

        return redirect()->route('admin.enquiries')->with('ok', 'Enquiry created.');
    }

    public function enquiryEdit(Enquiry $enquiry)
    {
        return view('admin.enquiry-form', ['enquiry' => $enquiry]);
    }

    public function enquiryUpdate(Request $request, Enquiry $enquiry)
    {
        $enquiry->update($this->enquiryData($request));

        return redirect()->route('admin.enquiries')->with('ok', 'Enquiry updated.');
    }

    public function enquiryDestroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries')->with('ok', 'Enquiry deleted.');
    }

    /** Admin "Mark Closed" / reopen is done via the Status field on the form. */
    private function enquiryData(Request $request): array
    {
        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'gender_required' => ['required', 'in:Male,Female,Any'],
            'location' => ['nullable', 'string', 'max:255'],
            'teaching_mode' => ['required', 'in:Online,Offline,Teacher Place,Institute'],
            'grade' => ['required', 'string', 'max:40'],
            'subjects' => ['required', 'string', 'max:500'],
            'sessions_per_month' => ['nullable', 'integer', 'min:0', 'max:60'],
            'budget' => ['nullable', 'string', 'max:60'],
            'requirements' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:Open,Closed'],
        ]);
        if ($data['status'] === 'Closed') {
            $data['close_reason'] = 'Manually Closed';
        } else {
            $data['close_reason'] = null;
        }

        return $data;
    }

    // ---- Transactions ----

    public function transactions()
    {
        return view('admin.transactions', [
            'transactions' => Transaction::with(['teacher', 'assignedTo'])->latest()->paginate(25),
        ]);
    }

    /**
     * Admin verifies a payment: mark it completed and activate the plan
     * as a subscription with the plan's lead quota.
     */
    public function approve(Transaction $transaction)
    {
        if ($transaction->status === 'Completed') {
            return back()->with('ok', 'This payment is already approved.');
        }

        DB::transaction(function () use ($transaction) {
            $transaction->update(['status' => 'Completed']);

            if ($plan = $transaction->plan) {
                Subscription::create([
                    'teacher_id' => $transaction->teacher_id,
                    'plan_id' => $plan->id,
                    'leads_total' => $plan->students,
                    'leads_used' => 0,
                    'price' => $transaction->amount,
                    'start_date' => now()->toDateString(),
                    'end_date' => now()->addDays($plan->validity_days)->toDateString(),
                    'status' => 'active',
                ]);
            }
        });

        return back()->with('ok', 'Payment approved.');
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
