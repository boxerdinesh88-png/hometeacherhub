<?php

namespace Tests\Feature;

use App\Models\Teacher;
use App\Models\TeacherDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TutorDocumentsTest extends TestCase
{
    use RefreshDatabase;

    private function form(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'New Kumar Tutor', 'phone' => '9888888888', 'email' => 'new@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'teaching_mode' => 'Online', 'experience' => 2, 'date_of_birth' => '1995-04-02', 'gender' => 'F',
            'permanent_address' => '1 Old Lane', 'current_address' => '2 New Lane', 'location' => 'Saket, Delhi',
            'qualifications' => 'B.Ed', 'expected_fees' => 500, 'vehicle_owned' => '0', 'id_type' => 'Aadhaar Card',
            'class_subjects' => ['IX' => ['Mathematics', 'Physics', 'Not A Subject']], 'confirm' => '1',
            'id_proof' => UploadedFile::fake()->create('aadhaar.pdf', 100, 'application/pdf'),
            'photo' => UploadedFile::fake()->create('photo.jpg', 50, 'image/jpeg'),
            'qualification' => UploadedFile::fake()->create('degree.pdf', 200, 'application/pdf'),
            'address_proof' => UploadedFile::fake()->create('bill.pdf', 120, 'application/pdf'),
        ], $overrides);
    }

    public function test_registration_with_documents_stores_files_privately(): void
    {
        Storage::fake('local');

        $this->post('/tutor-register', $this->form())->assertRedirect('/tutor-register');

        $teacher = Teacher::where('email', 'new@example.com')->firstOrFail();
        $this->assertSame(['id_proof', 'photo', 'qualification', 'address_proof'], $teacher->documents()->pluck('type')->all());
        $this->assertDatabaseHas('teacher_documents', ['teacher_id' => $teacher->id, 'type' => 'id_proof', 'label' => 'Aadhaar Card']);
        foreach ($teacher->documents as $doc) {
            Storage::disk('local')->assertExists($doc->path);
        }
    }

    public function test_registration_saves_selected_subjects_and_classes(): void
    {
        Storage::fake('local');

        $this->post('/tutor-register', $this->form())->assertRedirect('/tutor-register');

        $this->assertDatabaseHas('teachers', [
            'email' => 'new@example.com', 'subjects' => 'Mathematics, Physics', 'classes' => 'Class IX–X',
            'first_name' => 'New', 'last_name' => 'Kumar Tutor', 'current_address' => '2 New Lane', 'vehicle_owned' => 0,
        ]);
        $this->get('/tutor-register')->assertSee('Registration Successful!')->assertSee('Go to Teacher Portal');
        $this->get('/tutor-register')->assertDontSee('Registration Successful!');
    }

    public function test_registration_requires_at_least_one_subject(): void
    {
        Storage::fake('local');

        $this->post('/tutor-register', $this->form(['class_subjects' => ['IX' => ['Not A Subject']]]))->assertSessionHasErrors('class_subjects');
    }

    public function test_registration_requires_the_completion_confirmation(): void
    {
        Storage::fake('local');

        $this->post('/tutor-register', $this->form(['confirm' => null]))->assertSessionHasErrors('confirm');
    }

    public function test_registration_requires_id_and_photo(): void
    {
        Storage::fake('local');
        $data = $this->form();
        unset($data['id_proof'], $data['photo']);

        $this->post('/tutor-register', $data)->assertSessionHasErrors(['id_proof', 'photo']);
        $this->assertDatabaseMissing('users', ['email' => 'new@example.com']);
    }

    public function test_rejects_unsupported_file_type(): void
    {
        Storage::fake('local');

        $this->post('/tutor-register', $this->form([
            'id_proof' => UploadedFile::fake()->create('virus.exe', 10),
        ]))->assertSessionHasErrors('id_proof');
    }

    public function test_only_admin_can_download_a_document(): void
    {
        Storage::fake('local');
        $teacher = Teacher::create(['first_name' => 'T', 'email' => 't@example.com', 'phone' => '1']);
        Storage::disk('local')->put('teacher-documents/1/id.pdf', 'x');
        $doc = TeacherDocument::create([
            'teacher_id' => $teacher->id, 'type' => 'id_proof', 'label' => 'PAN Card',
            'path' => 'teacher-documents/1/id.pdf', 'original_name' => 'id.pdf',
        ]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.documents.download', $doc))->assertOk();
        $this->actingAs(User::factory()->create(['role' => 'teacher']))
            ->get(route('admin.documents.download', $doc))->assertForbidden();
    }

    public function test_each_field_is_validated_and_nothing_is_saved_on_error(): void
    {
        Storage::fake('local');
        User::factory()->create(['email' => 'taken@example.com']);

        foreach ([
            ['phone', '98888'], ['phone', '98888abcde'], ['email', 'not-an-email'], ['email', 'taken@example.com'], ['password', 'short'],
            ['password_confirmation', 'different1', 'password'], ['full_name', '   '], ['date_of_birth', '2999-01-01'], ['gender', 'X'],
            ['alternate_contact', '12'], ['permanent_address', ''], ['current_address', ''], ['location', ''], ['experience', '-1'],
            ['qualifications', ''], ['expected_fees', '99'], ['vehicle_owned', ''], ['teaching_mode', 'Offline'],
            ['photo', UploadedFile::fake()->create('big.jpg', 3000, 'image/jpeg')],
        ] as $case) {
            [$field, $value] = $case;
            $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class)
                ->postJson('/tutor-register', $this->form([$field => $value]))->assertStatus(422)->assertJsonValidationErrors($case[2] ?? $field);
        }
        $this->assertDatabaseCount('teachers', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_background_submit_returns_where_to_go(): void
    {
        Storage::fake('local');
        $this->postJson('/tutor-register', $this->form())->assertOk()->assertJsonPath('redirect', route('tutor.register'));
        $this->assertAuthenticated();
    }
}
