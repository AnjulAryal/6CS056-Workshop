<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_web_index_renders_web_links_instead_of_api_urls(): void
    {
        $student = $this->createStudent();

        $response = $this->get(route('students.index'));

        $response->assertOk();
        $response->assertSee($student->name);
        $response->assertSee(url("/students/{$student->id}"), false);
        $response->assertSee(url("/students/{$student->id}/edit"), false);
        $response->assertDontSee("/api/students/{$student->id}", false);
    }

    public function test_student_web_show_and_edit_pages_render_properly(): void
    {
        $student = $this->createStudent(['name' => 'Jane Doe']);

        $showResponse = $this->get(route('students.show', $student));
        $editResponse = $this->get(route('students.edit', $student));

        $showResponse->assertOk();
        $showResponse->assertSee('Student Details');
        $showResponse->assertSee($student->name);
        $showResponse->assertSee(url("/students/{$student->id}/edit"), false);
        $showResponse->assertDontSee('/api/students', false);

        $editResponse->assertOk();
        $editResponse->assertSee('Edit Student');
        $editResponse->assertSee('action="'.url("/students/{$student->id}").'"', false);
        $editResponse->assertDontSee('/api/students', false);
    }

    public function test_student_web_crud_redirects_to_web_routes(): void
    {
        $payload = [
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'phone' => '9800000001',
            'address' => 'Kathmandu',
            'date_of_birth' => '2001-05-10',
        ];

        $storeResponse = $this->post(route('students.store'), $payload);

        $student = Student::query()->where('email', 'alice@example.com')->firstOrFail();

        $storeResponse->assertRedirect(url('/students'));

        $updateResponse = $this->put(route('students.update', $student), [
            ...$payload,
            'name' => 'Alice Updated',
        ]);

        $updateResponse->assertRedirect(url("/students/{$student->id}"));
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Alice Updated',
        ]);

        $deleteResponse = $this->delete(route('students.destroy', $student));

        $deleteResponse->assertRedirect(url('/students'));
        $this->assertModelMissing($student);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createStudent(array $overrides = []): Student
    {
        return Student::create([
            'name' => 'Test Student',
            'email' => 'student'.uniqid().'@example.com',
            'phone' => '9800000000',
            'address' => '123 Main St',
            'date_of_birth' => '2000-01-15',
            ...$overrides,
        ]);
    }
}
