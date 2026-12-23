Hello {!! $teacher->first_name !!},

A new student enquiry matches your profile.

Class: {!! $e->grade !!}
Subjects: {!! $e->subjects !!}
Mode: {!! $e->teaching_mode !!}
Location: {!! $e->location ?: '-' !!}
Budget: {!! $e->budget ?: '-' !!}

Sign in to view the contact: {!! route('teacher.leads') !!}

{!! config('app.name') !!}
