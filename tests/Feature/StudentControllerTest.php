<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_cannot_access_student_routes(): void
    {
        $student = $this->createStudent();

        $this->get(route('students.index'))->assertRedirect(route('login'));
        $this->get(route('students.create'))->assertRedirect(route('login'));
        $this->post(route('students.store'), [])->assertRedirect(route('login'));
        $this->get(route('students.show', $student))->assertRedirect(route('login'));
        $this->get(route('students.edit', $student))->assertRedirect(route('login'));
        $this->put(route('students.update', $student), [])->assertRedirect(route('login'));
        $this->delete(route('students.destroy', $student))->assertRedirect(route('login'));
    }

    public function test_student_web_index_renders_web_links_instead_of_api_urls(): void
    {
        $user = User::factory()->create();
        $student = $this->createStudent();

        $response = $this->actingAs($user)->get(route('students.index'));

        $response->assertOk();
        $response->assertSee($student->name);
        $response->assertSee(url("/students/{$student->id}"), false);
        $response->assertSee(url("/students/{$student->id}/edit"), false);
        $response->assertDontSee("/api/students/{$student->id}", false);
    }

    public function test_student_web_show_and_edit_pages_render_properly(): void
    {
        $user = User::factory()->create();
        $student = $this->createStudent(['name' => 'Jane Doe']);

        $showResponse = $this->actingAs($user)->get(route('students.show', $student));
        $editResponse = $this->actingAs($user)->get(route('students.edit', $student));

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

    public function test_authenticated_users_share_full_student_crud_access(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $payload = [
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'phone' => '9800000001',
            'address' => 'Kathmandu',
            'date_of_birth' => '2001-05-10',
        ];

        $storeResponse = $this->actingAs($userA)->post(route('students.store'), $payload);

        $student = Student::query()->where('email', 'alice@example.com')->firstOrFail();

        $storeResponse->assertRedirect(url('/students'));

        $updateResponse = $this->actingAs($userB)->put(route('students.update', $student), [
            ...$payload,
            'name' => 'Alice Updated',
        ]);

        $updateResponse->assertRedirect(url("/students/{$student->id}"));
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Alice Updated',
        ]);

        $deleteResponse = $this->actingAs($userB)->delete(route('students.destroy', $student));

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
