<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiCourseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_api_course_request_returns_401(): void
    {
        $this->getJson(route('api.courses.index'))->assertUnauthorized();
    }

    public function test_lists_owned_courses_with_success_message(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = Course::factory()->for($user)->create(['name' => 'API Architecture']);
        Course::factory()->for($otherUser)->create(['name' => 'Other API Course']);

        Sanctum::actingAs($user);

        $response = $this->getJson(route('api.courses.index'));

        $response->assertOk()
            ->assertJsonPath('message', 'Courses retrieved successfully!')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $course->id)
            ->assertJsonPath('data.0.name', 'API Architecture');
    }

    public function test_creates_course_and_returns_201_with_success_message(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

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
            'user_id' => $user->id,
            'name' => 'Laravel REST APIs',
            'duration' => 8,
            'difficulty' => 'Hard',
        ]);
    }

    public function test_shows_course_with_success_message(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->for($user)->create(['name' => 'Database Indexing']);
        Sanctum::actingAs($user);

        $response = $this->getJson(route('api.courses.show', $course));

        $response->assertOk()
            ->assertJsonPath('message', 'Course retrieved successfully!')
            ->assertJsonPath('data.id', $course->id)
            ->assertJsonPath('data.name', 'Database Indexing');
    }

    public function test_updates_course_and_returns_200_with_success_message(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->for($user)->create(['name' => 'Old Course']);
        Sanctum::actingAs($user);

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
        $user = User::factory()->create();
        $course = Course::factory()->for($user)->create();
        Sanctum::actingAs($user);

        $response = $this->deleteJson(route('api.courses.destroy', $course));

        $response->assertOk()
            ->assertExactJson([
                'message' => 'Course deleted successfully!',
            ]);

        $this->assertModelMissing($course);
    }

    public function test_forbids_accessing_another_users_course_via_api(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = Course::factory()->for($owner)->create();
        Sanctum::actingAs($otherUser);

        $this->getJson(route('api.courses.show', $course))->assertForbidden();
        $this->deleteJson(route('api.courses.destroy', $course))->assertForbidden();
    }

    public function test_returns_422_validation_error_when_creating_invalid_course(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson(route('api.courses.store'), []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);

        $this->assertDatabaseCount('courses', 0);
    }
}
