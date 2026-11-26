<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiCourseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_lists_courses_with_success_message(): void
    {
        $course = Course::factory()->create(['name' => 'API Architecture']);

        $response = $this->getJson(route('api.courses.index'));

        $response->assertOk()
            ->assertJsonPath('message', 'Courses retrieved successfully!')
            ->assertJsonPath('data.0.id', $course->id)
            ->assertJsonPath('data.0.name', 'API Architecture');
    }

    public function test_creates_course_and_returns_201_with_success_message(): void
    {
        $payload = [
            'name' => 'Laravel REST APIs',
            'description' => 'Build clean APIs.',
            'duration' => 8,
            'fee' => 450.00,
            'difficulty' => 'Hard',
            'is_active' => true,
        ];

        $response = $this->postJson(route('api.courses.store'), $payload);

        $response->assertCreated()
            ->assertJsonPath('message', 'Course created successfully!')
            ->assertJsonPath('data.name', 'Laravel REST APIs');

        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel REST APIs',
            'duration' => 8,
            'difficulty' => 'Hard',
        ]);
    }

    public function test_shows_course_with_success_message(): void
    {
        $course = Course::factory()->create(['name' => 'Database Indexing']);

        $response = $this->getJson(route('api.courses.show', $course));

        $response->assertOk()
            ->assertJsonPath('message', 'Course retrieved successfully!')
            ->assertJsonPath('data.id', $course->id)
            ->assertJsonPath('data.name', 'Database Indexing');
    }

    public function test_updates_course_and_returns_200_with_success_message(): void
    {
        $course = Course::factory()->create(['name' => 'Old Course']);

        $response = $this->putJson(route('api.courses.update', $course), [
            'name' => 'Updated Course',
            'description' => 'Updated description.',
            'duration' => 12,
            'fee' => 599.99,
            'difficulty' => 'Medium',
            'is_active' => false,
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Course updated successfully!')
            ->assertJsonPath('data.name', 'Updated Course')
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated Course',
            'duration' => 12,
        ]);
    }

    public function test_deletes_course_and_returns_200_with_success_message(): void
    {
        $course = Course::factory()->create();

        $response = $this->deleteJson(route('api.courses.destroy', $course));

        $response->assertOk()
            ->assertExactJson([
                'message' => 'Course deleted successfully!',
            ]);

        $this->assertModelMissing($course);
    }

    public function test_returns_422_validation_error_when_creating_invalid_course(): void
    {
        $response = $this->postJson(route('api.courses.store'), []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);

        $this->assertDatabaseCount('courses', 0);
    }
}
