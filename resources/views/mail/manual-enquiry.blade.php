Hello {!! $teacher->first_name !!},

{!! $e['urgency_line'] ?? 'A new student enquiry matches your teaching profile.' !!}

Student / Parent: {!! $e['student_name'] !!}
Subject: {!! $e['subject'] !!}
Class: {!! $e['class_name'] !!}
Mode: {!! $e['mode'] !!}
Location: {!! $e['location'] ?? '-' !!}
Budget: {!! $e['budget'] !!}

Sign in to see your enquiries: {!! route('teacher.leads') !!}

{!! config('app.name') !!}
