<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\PaymentRequest;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PublicController extends Controller
{
    public function landing()
    {
        $recent = Enquiry::where('status', 'Open')->latest()->take(6)->get();

        return view('public.landing', compact('recent'));
    }

    /** Student "Course Registration" form -> creates an open Enquiry (lead). */
    public function enquiryForm()
    {
        return view('public.enquiry', ['groups' => $this->classGroups()]);
    }

    /** Class group => its classes, each with the subjects offered: the choices in the registration steps. */
    private function classGroups(): array
    {
        $groups = [];
        foreach (config('teaching') as $row) {
            $groups[$row['group']] = ($groups[$row['group']] ?? []) + array_fill_keys($row['classes'], $row['subjects']);
        }

        return $groups;
    }

    public function enquiryStore(Request $request)
    {
        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'gender_required' => ['required', 'in:Male,Female,Any'],
            'location' => ['nullable', 'string', 'max:255'],
            'teaching_mode' => ['required', 'in:Online,Offline,Teacher Place,Institute'],
            'email' => ['nullable', 'email', 'max:255'],
            'grade' => ['required', Rule::in(array_merge(...array_column(config('teaching'), 'classes')))],
            'subjects' => ['required', 'array', 'min:1', 'max:10'],
            'subjects.*' => ['string', Rule::in(array_merge(...array_column(config('teaching'), 'subjects')))],
            'sessions_per_month' => ['nullable', 'integer', 'min:0', 'max:60'],
            'budget' => ['nullable', 'string', 'max:60'],
            'requirements' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['sessions_per_month'] ??= 0; // left blank arrives as null, the column is NOT NULL
        $data['subjects'] = implode(', ', $data['subjects']);
        Enquiry::create($data)->refresh()->alertTeachers();

        return redirect()->route('forms')->with('ok', 'Your enquiry has been saved. We will contact you soon.');
    }

    /** Tutor signup -> creates login user (role teacher) + teacher profile. */
    public function tutorForm()
    {
        return view('public.tutor');
    }

    public function tutorStore(Request $request)
    {
        $file = ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];
        $data = $request->validate([
            'phone' => ['required', 'digits:10'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email', 'unique:teachers,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'full_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'after:1900-01-01', 'before:today'],
            'gender' => ['required', 'in:M,F,O'],
            'alternate_contact' => ['nullable', 'digits:10'],
            'permanent_address' => ['required', 'string', 'max:255'],
            'current_address' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'experience' => ['required', 'integer', 'min:0', 'max:60'],
            'qualifications' => ['required', 'string', 'max:255'],
            'expected_fees' => ['required', 'numeric', 'min:100', 'max:1000000'],
            'vehicle_owned' => ['required', 'boolean'],
            'teaching_mode' => ['required', Rule::in(Teacher::MODES)],
            'id_type' => ['required', 'in:Aadhaar Card,PAN Card,Passport,Voter ID,Driving Licence'],
            'id_proof' => ['required', ...$file],
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'qualification' => ['required', ...$file],
            'address_proof' => ['required', ...$file],
            'experience_certificate' => ['nullable', ...$file],
            'class_subjects' => ['required', 'array'],
            'confirm' => ['accepted'],
        ], [
            'phone.digits' => 'Phone number must be 10 digits.',
            'email.unique' => 'This email is already registered. Please sign in instead.',
            'uploaded' => 'This file could not be uploaded. Please choose a smaller file.',
        ]);

        $picked = Teacher::knownSubjects($data['class_subjects']);
        if (! $picked) {
            throw ValidationException::withMessages(['class_subjects' => 'Please select at least one subject.']);
        }

        $user = DB::transaction(function () use ($request, $data, $picked) {
            $user = User::create([
                'name' => $data['full_name'], 'email' => $data['email'],
                'password' => Hash::make($data['password']), 'role' => 'teacher',
            ]);
            [$first, $last] = array_pad(explode(' ', $data['full_name'], 2), 2, null);
            $teacher = Teacher::create(['user_id' => $user->id, 'first_name' => $first, 'last_name' => $last]
                + Arr::only($data, ['email', 'phone', 'date_of_birth', 'gender', 'alternate_contact', 'permanent_address', 'current_address',
                    'location', 'experience', 'qualifications', 'expected_fees', 'vehicle_owned', 'teaching_mode']));
            $teacher->savePickedSubjects($picked);

            // Files go to the private "local" disk, never the public web root.
            foreach (['id_proof', 'photo', 'qualification', 'address_proof', 'experience_certificate'] as $type) {
                if ($file = $request->file($type)) {
                    $teacher->documents()->create([
                        'type' => $type,
                        'label' => $type === 'id_proof' ? $data['id_type'] : null,
                        'path' => $file->store('teacher-documents/'.$teacher->id, 'local'),
                        'original_name' => $file->getClientOriginalName(),
                    ]);
                }
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->flash('registered', true); // shows the "Complete" step

        // The page sends the form in the background, so chosen files survive a validation error.
        return $request->expectsJson() ? response()->json(['redirect' => route('tutor.register')]) : redirect()->route('tutor.register');
    }

    /** Online payment request form (no card details are collected here). */
    public function payOnline()
    {
        return view('public.payonline');
    }

    public function payOnlineStore(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'amount' => ['required', 'numeric', 'min:1', 'max:1000000'],
        ]);

        PaymentRequest::create($data);

        return redirect()->route('payonline')->with('ok', 'Thanks. Our team will confirm your payment request shortly.');
    }

    /** Filter lists shown on the Search Teachers page. */
    const SUBJECTS = ['Mathematics', 'Science', 'Biology', 'Physics', 'Chemistry', 'English', 'Hindi', 'Accounts', 'Economics', 'Commerce', 'History', 'Geography', 'Social Studies', 'Computer Science', 'Music'];
    const EXPERIENCE = ['0-2', '3-5', '6-10', '10+'];
    const FEES = ['200-400', '400-600', '600-800', '800+'];      // per hour
    const BUDGETS = ['0-3000', '3000-5000', '5000-8000', '8000+']; // per month
    const CLASSES = ['Nursery', 'Class I–V', 'Class VI–VIII', 'Class IX–X', 'Class XI–XII', 'Undergraduate'];

    /** "3-5" => [3, 5], "10+" => [10, a very large number] */
    private function range(string $value): array
    {
        return str_ends_with($value, '+') ? [(int) $value, 99999999] : array_map('intval', explode('-', $value));
    }

    /** Public list of open enquiries. The name, phone, email and message are never sent to this page. */
    public function students(Request $request)
    {
        $f = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'location' => ['nullable', 'string', 'max:255'],
            'class' => ['nullable', Rule::in(self::CLASSES)],
            'subject' => ['nullable', 'string', 'max:80'],
            'budget' => ['nullable', Rule::in(self::BUDGETS)],
            'mode' => ['nullable', 'in:Online,Offline,Teacher Place,Institute'],
            'gender' => ['nullable', 'in:Male,Female'],
            'sort' => ['nullable', 'in:budget,applied'],
        ]);
        $budget = 'CAST(budget AS UNSIGNED)'; // "5000-7000" is stored as typed; this reads the first number

        $query = Enquiry::where('status', 'Open')
            ->when($f['q'] ?? null, fn ($w, $q) => $w->where(fn ($x) => $x->where('subjects', 'like', "%$q%")
                ->orWhere('grade', $q)->orWhere('location', 'like', "%$q%")))
            ->when($f['location'] ?? null, fn ($w, $v) => $w->where('location', $v))
            ->when($f['class'] ?? null, fn ($w, $v) => $w->whereIn('grade', array_keys($this->classGroups()[$v])))
            ->when($f['subject'] ?? null, fn ($w, $v) => $w->where(fn ($x) => $x->where('subjects', 'like', "%$v%")->orWhere('subjects', 'like', '%All Subjects%')))
            ->when($f['budget'] ?? null, fn ($w, $v) => $w->whereRaw("$budget > 0 and $budget between ? and ?", $this->range($v)))
            ->when($f['mode'] ?? null, fn ($w, $v) => $w->where('teaching_mode', $v))
            ->when($f['gender'] ?? null, fn ($w, $v) => $w->whereIn('gender_required', [$v, 'Any']));

        match ($f['sort'] ?? null) {
            'budget' => $query->orderByRaw("$budget desc"),
            'applied' => $query->orderByDesc('views_count'),
            default => $query->latest(),
        };

        return view('public.students', [
            'enquiries' => $query->paginate(10)->withQueryString(),
            'locations' => Enquiry::where('status', 'Open')->whereNotNull('location')->distinct()->orderBy('location')->pluck('location')->all(),
            'filters' => $f,
        ]);
    }

    public function teacherProfile(Teacher $teacher)
    {
        return view('public.teacher-profile', ['t' => $teacher]);
    }

    public function contact(Request $request)
    {
        return view('public.contact', ['tutor' => Teacher::find($request->integer('teacher'))]);
    }

    public function contactStore(Request $request)
    {
        ContactMessage::create($request->validate([
            'teacher_id' => ['nullable', 'integer', 'exists:teachers,id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'required_with:teacher_id', 'string', 'max:20'],
            'message' => ['required', 'string', 'max:2000'],
        ]));

        return back()->with('ok', 'Thank you. We have received your message and will reply soon.');
    }

    public function policy(string $slug)
    {
        [$title, $subtitle, $sections] = config("policies.$slug") ?? abort(404);

        return view('public.policy', compact('title', 'subtitle', 'sections'));
    }

    /** Public tutor search: /teachers?subject=&class=&location=&q=&sort= */
    public function teachersSearch(Request $request)
    {
        $f = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'subject' => ['nullable', 'string', 'max:80'],
            'class' => ['nullable', 'string', 'max:40'],
            'location' => ['nullable', 'string', 'max:255'],
            'experience' => ['nullable', Rule::in(self::EXPERIENCE)],
            'fees' => ['nullable', Rule::in(self::FEES)],
            'sort' => ['nullable', 'in:experience,fees_low,fees_high'],
        ]);

        $query = Teacher::query();
        if (! empty($f['q'])) {
            $query->where(fn ($w) => $w->where('first_name', 'like', "%{$f['q']}%")
                ->orWhere('subjects', 'like', "%{$f['q']}%")
                ->orWhere('location', 'like', "%{$f['q']}%"));
        }
        if (! empty($f['subject'])) {
            $query->where(fn ($w) => $w->where('subjects', 'like', "%{$f['subject']}%")
                ->orWhere('subjects', 'like', '%All Subjects%'));
        }
        if (! empty($f['class'])) {
            $query->where('classes', 'like', "%{$f['class']}%");
        }
        if (! empty($f['location'])) {
            $query->where('location', $f['location']);
        }
        if (! empty($f['experience'])) {
            $query->whereBetween('experience', $this->range($f['experience']));
        }
        if (! empty($f['fees'])) {
            $query->whereBetween('expected_fees', $this->range($f['fees']));
        }
        match ($f['sort'] ?? null) {
            'experience' => $query->orderByDesc('experience'),
            'fees_low' => $query->orderBy('expected_fees'),
            'fees_high' => $query->orderByDesc('expected_fees'),
            default => $query->orderBy('first_name'),
        };

        $teachers = $query->paginate(9)->withQueryString();
        $locations = Teacher::whereNotNull('location')->distinct()->orderBy('location')->pluck('location');

        return view('public.teachers', [
            'teachers' => $teachers,
            'locations' => $locations,
            'subjects' => self::SUBJECTS,
            'classes' => self::CLASSES,
            'filters' => $f,
        ]);
    }
}
