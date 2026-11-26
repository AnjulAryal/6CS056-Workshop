<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiStudentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_lists_students_with_success_message(): void
    {
        $student = $this->createStudent(['name' => 'John API']);

        $response = $this->getJson(route('api.students.index'));

        $response->assertOk()
            ->assertJsonPath('message', 'Students retrieved successfully!')
            ->assertJsonPath('data.0.id', $student->id)
            ->assertJsonPath('data.0.name', 'John API');
    }

    public function test_creates_student_and_returns_201_with_success_message(): void
    {
        $payload = [
            'name' => 'Sita Gurung',
            'email' => 'sita@example.com',
            'phone' => '9811111111',
            'address' => 'Pokhara',
            'date_of_birth' => '2002-08-20',
        ];

        $response = $this->postJson(route('api.students.store'), $payload);

        $response->assertCreated()
            ->assertJsonPath('message', 'Student created successfully!')
            ->assertJsonPath('data.email', 'sita@example.com');

        $this->assertDatabaseHas('students', [
            'name' => 'Sita Gurung',
            'email' => 'sita@example.com',
        ]);
    }

    public function test_shows_student_with_success_message(): void
    {
        $student = $this->createStudent(['name' => 'Ram Thapa']);

        $response = $this->getJson(route('api.students.show', $student));

        $response->assertOk()
            ->assertJsonPath('message', 'Student retrieved successfully!')
            ->assertJsonPath('data.id', $student->id)
            ->assertJsonPath('data.name', 'Ram Thapa');
    }

    public function test_updates_student_and_returns_200_with_success_message(): void
    {
        $student = $this->createStudent(['name' => 'Before Name']);

        $response = $this->putJson(route('api.students.update', $student), [
            'name' => 'After Name',
            'email' => $student->email,
            'phone' => '9822222222',
            'address' => 'Lalitpur',
            'date_of_birth' => '2000-03-12',
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Student updated successfully!')
            ->assertJsonPath('data.name', 'After Name')
            ->assertJsonPath('data.phone', '9822222222');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'After Name',
            'phone' => '9822222222',
        ]);
    }

    public function test_deletes_student_and_returns_200_with_success_message(): void
    {
        $student = $this->createStudent();

        $response = $this->deleteJson(route('api.students.destroy', $student));

        $response->assertOk()
            ->assertExactJson([
                'message' => 'Student deleted successfully!',
            ]);

        $this->assertModelMissing($student);
    }

    public function test_returns_422_validation_error_when_creating_invalid_student(): void
    {
        $response = $this->postJson(route('api.students.store'), []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone']);

        $this->assertDatabaseCount('students', 0);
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
