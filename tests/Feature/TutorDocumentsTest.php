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
            'first_name' => 'New', 'phone' => '9888888888', 'email' => 'new@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'teaching_mode' => 'Online', 'experience' => 2, 'id_type' => 'Aadhaar Card',
            'subjects' => ['Mathematics', 'Physics'], 'classes' => ['Class IX–X'], 'confirm' => '1',
            'id_proof' => UploadedFile::fake()->create('aadhaar.pdf', 100, 'application/pdf'),
            'photo' => UploadedFile::fake()->create('photo.jpg', 50, 'image/jpeg'),
            'qualification' => UploadedFile::fake()->create('degree.pdf', 200, 'application/pdf'),
            'address_proof' => UploadedFile::fake()->create('bill.pdf', 120, 'application/pdf'),
        ], $overrides);
    }

    public function test_registration_with_documents_stores_files_privately(): void
    {
        Storage::fake('local');

        $this->post('/tutor-register', $this->form())->assertRedirect('/app');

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

        $this->post('/tutor-register', $this->form())->assertRedirect('/app');

        $this->assertDatabaseHas('teachers', [
            'email' => 'new@example.com', 'subjects' => 'Mathematics, Physics', 'classes' => 'Class IX–X',
        ]);
    }

    public function test_registration_requires_at_least_one_subject(): void
    {
        Storage::fake('local');

        $this->post('/tutor-register', $this->form(['subjects' => []]))->assertSessionHasErrors('subjects');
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
}
