<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\PaymentRequest;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PublicController extends Controller
{
    public function landing()
    {
        $recent = Enquiry::where('status', 'Open')->latest()->take(3)->get();

        return view('public.landing', compact('recent'));
    }

    /** Student "Course Registration" form -> creates an open Enquiry (lead). */
    public function enquiryForm()
    {
        return view('public.enquiry');
    }

    public function enquiryStore(Request $request)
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
        ]);

        Enquiry::create($data);

        return redirect()->route('forms')->with('ok', 'Your enquiry has been saved. We will contact you soon.');
    }

    /** Tutor signup -> creates login user (role teacher) + teacher profile. */
    public function tutorForm()
    {
        return view('public.tutor', ['subjects' => self::SUBJECTS, 'classes' => self::CLASSES]);
    }

    public function tutorStore(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email', 'unique:teachers,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'teaching_mode' => ['required', 'in:Online,Offline,Teacher Place,Institute'],
            'experience' => ['nullable', 'integer', 'min:0', 'max:60'],
            'subjects' => ['required', 'array', 'min:1'],
            'subjects.*' => ['string', 'in:'.implode(',', self::SUBJECTS)],
            'classes' => ['nullable', 'array'],
            'classes.*' => ['string', 'in:'.implode(',', self::CLASSES)],
            'confirm' => ['accepted'],
            'id_type' => ['required', 'in:Aadhaar Card,PAN Card,Passport,Voter ID,Driving Licence'],
            'id_proof' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'qualification' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'address_proof' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'experience_certificate' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $user = User::create([
            'name' => trim($data['first_name'].' '.($data['last_name'] ?? '')),
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'teacher',
        ]);

        $teacher = Teacher::create([
            'user_id' => $user->id,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'] ?? null,
            'email' => $data['email'],
            'phone' => $data['phone'],
            'teaching_mode' => $data['teaching_mode'],
            'experience' => $data['experience'] ?? 0,
            'subjects' => implode(', ', $data['subjects']),
            'classes' => implode(', ', $data['classes'] ?? []),
        ]);

        // Files go to the private "local" disk, never the public web root.
        $documents = [
            'id_proof' => $data['id_type'],
            'photo' => null,
            'qualification' => null,
            'address_proof' => null,
            'experience_certificate' => null,
        ];
        foreach ($documents as $type => $label) {
            if (! $request->hasFile($type)) {
                continue;
            }
            $file = $request->file($type);
            $teacher->documents()->create([
                'type' => $type,
                'label' => $label,
                'path' => $file->store('teacher-documents/'.$teacher->id, 'local'),
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        Auth::login($user);

        return redirect()->route('teacher.dashboard');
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
    const CLASSES = ['Nursery', 'Class I–V', 'Class VI–VIII', 'Class IX–X', 'Class XI–XII', 'Undergraduate'];

    /** Public tutor search: /teachers?subject=&class=&location=&q=&sort= */
    public function teachersSearch(Request $request)
    {
        $f = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'subject' => ['nullable', 'string', 'max:80'],
            'class' => ['nullable', 'string', 'max:40'],
            'location' => ['nullable', 'string', 'max:80'],
            'sort' => ['nullable', 'in:experience,fees_low,fees_high'],
        ]);

        $query = Teacher::query();
        if (! empty($f['q'])) {
            $query->where(fn ($w) => $w->where('first_name', 'like', "%{$f['q']}%")
                ->orWhere('subjects', 'like', "%{$f['q']}%")
                ->orWhere('location', 'like', "%{$f['q']}%"));
        }
        if (! empty($f['subject'])) {
            $query->where('subjects', 'like', "%{$f['subject']}%");
        }
        if (! empty($f['class'])) {
            $query->where('classes', 'like', "%{$f['class']}%");
        }
        if (! empty($f['location'])) {
            $query->where('location', $f['location']);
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
