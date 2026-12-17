<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Database\Seeders\CourseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_cannot_access_course_routes(): void
    {
        $course = Course::factory()->create();

        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('courses.search'))->assertRedirect(route('login'));
        $this->getJson(route('courses.search'))->assertUnauthorized();
        $this->get(route('courses.create'))->assertRedirect(route('login'));
        $this->post(route('courses.store'), [])->assertRedirect(route('login'));
        $this->get(route('courses.show', $course))->assertRedirect(route('login'));
        $this->get(route('courses.edit', $course))->assertRedirect(route('login'));
        $this->put(route('courses.update', $course), [])->assertRedirect(route('login'));
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('login'));
    }

    public function test_course_web_index_renders_only_owned_courses_search_input_and_web_links(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownedCourse = Course::factory()->for($owner)->create(['name' => 'Owner Course']);
        $otherCourse = Course::factory()->for($otherUser)->create(['name' => 'Hidden Course']);

        $response = $this->actingAs($owner)->get(route('courses.index'));

        $response->assertOk();
        $response->assertSee('id="course-search"', false);
        $response->assertSee('id="course-results"', false);
        $response->assertSee('js/courses.js', false);
        $response->assertSee($ownedCourse->name);
        $response->assertDontSee($otherCourse->name);
        $response->assertSee(url("/courses/{$ownedCourse->id}"), false);
        $response->assertSee(url("/courses/{$ownedCourse->id}/edit"), false);
        $response->assertDontSee("/api/courses/{$ownedCourse->id}", false);
    }

    public function test_course_search_returns_only_matching_owned_courses_for_regular_user(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $matchingCourse = Course::factory()->for($owner)->create(['name' => 'Laravel Fundamentals']);
        Course::factory()->for($owner)->create(['name' => 'React Basics']);
        Course::factory()->for($otherUser)->create(['name' => 'Laravel Security']);

        $response = $this->actingAs($owner)->getJson(route('courses.search', ['search' => 'Laravel']));

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $matchingCourse->id)
            ->assertJsonPath('0.name', 'Laravel Fundamentals');
    }

    public function test_course_search_returns_empty_array_when_no_courses_match(): void
    {
        $owner = User::factory()->create();
        Course::factory()->for($owner)->create(['name' => 'Laravel Fundamentals']);

        $response = $this->actingAs($owner)->getJson(route('courses.search', ['search' => 'NonExistentCourse']));

        $response->assertOk()
            ->assertExactJson([]);
    }

    public function test_clearing_course_search_returns_all_owned_courses(): void
    {
        $owner = User::factory()->create();
        Course::factory()->for($owner)->create(['name' => 'Course One']);
        Course::factory()->for($owner)->create(['name' => 'Course Two']);

        $response = $this->actingAs($owner)->getJson(route('courses.search', ['search' => '']));

        $response->assertOk()
            ->assertJsonCount(2);
    }

    public function test_admin_can_search_all_users_courses(): void
    {
        $admin = User::factory()->admin()->create();
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        Course::factory()->for($userA)->create(['name' => 'Laravel Alpha']);
        Course::factory()->for($userB)->create(['name' => 'Laravel Beta']);
        Course::factory()->for($userB)->create(['name' => 'Python Gamma']);

        $response = $this->actingAs($admin)->getJson(route('courses.search', ['search' => 'Laravel']));

        $response->assertOk()
            ->assertJsonCount(2);
    }

    public function test_course_web_show_and_edit_pages_render_for_owner(): void
    {
        $owner = User::factory()->create();
        $course = Course::factory()->for($owner)->create(['name' => 'PHP Deep Dive']);

        $showResponse = $this->actingAs($owner)->get(route('courses.show', $course));
        $editResponse = $this->actingAs($owner)->get(route('courses.edit', $course));

        $showResponse->assertOk();
        $showResponse->assertSee('Course Details');
        $showResponse->assertSee($course->name);
        $showResponse->assertSee(url("/courses/{$course->id}/edit"), false);
        $showResponse->assertDontSee('/api/courses', false);

        $editResponse->assertOk();
        $editResponse->assertSee('Edit Course');
        $editResponse->assertSee('action="'.url("/courses/{$course->id}").'"', false);
        $editResponse->assertDontSee('/api/courses', false);
    }

    public function test_creating_course_sets_authenticated_user_id_and_ignores_submitted_user_id(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($owner)->post(route('courses.store'), [
            'user_id' => $otherUser->id,
            'name' => 'Web Testing 101',
            'description' => 'Learn HTTP feature tests.',
            'duration' => 6,
            'fee' => 299.50,
            'difficulty' => 'Medium',
            'is_active' => 1,
        ]);

        $course = Course::query()->where('name', 'Web Testing 101')->firstOrFail();

        $response->assertRedirect(url('/courses'));
        $this->assertSame($owner->id, $course->user_id);
    }

    public function test_owner_can_update_and_delete_own_course(): void
    {
        $owner = User::factory()->create();
        $course = Course::factory()->for($owner)->create(['name' => 'Initial Course']);

        $updateResponse = $this->actingAs($owner)->put(route('courses.update', $course), [
            'name' => 'Updated Course',
            'description' => 'Updated description.',
            'duration' => 8,
            'fee' => 350.00,
            'difficulty' => 'Hard',
            'is_active' => 1,
        ]);

        $updateResponse->assertRedirect(url("/courses/{$course->id}"));
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated Course',
        ]);

        $deleteResponse = $this->actingAs($owner)->delete(route('courses.destroy', $course));

        $deleteResponse->assertRedirect(url('/courses'));
        $this->assertModelMissing($course);
    }

    public function test_regular_user_cannot_view_edit_update_or_delete_another_users_course(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = Course::factory()->for($owner)->create(['name' => 'Protected Course']);

        $this->actingAs($otherUser)->get(route('courses.show', $course))->assertForbidden();
        $this->actingAs($otherUser)->get(route('courses.edit', $course))->assertForbidden();
        $this->actingAs($otherUser)->put(route('courses.update', $course), [
            'name' => 'Tampered',
            'duration' => 5,
            'fee' => 100,
            'difficulty' => 'Easy',
        ])->assertForbidden();
        $this->actingAs($otherUser)->delete(route('courses.destroy', $course))->assertForbidden();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Protected Course',
        ]);
    }

    public function test_admin_can_list_view_edit_update_and_delete_any_users_course(): void
    {
        $admin = User::factory()->admin()->create();
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $courseA = Course::factory()->for($userA)->create(['name' => 'Course A']);
        $courseB = Course::factory()->for($userB)->create(['name' => 'Course B']);

        $indexResponse = $this->actingAs($admin)->get(route('courses.index'));

        $indexResponse->assertOk();
        $indexResponse->assertSee('Course A');
        $indexResponse->assertSee('Course B');

        $this->actingAs($admin)->get(route('courses.show', $courseA))->assertOk();
        $this->actingAs($admin)->get(route('courses.edit', $courseA))->assertOk();

        $this->actingAs($admin)->put(route('courses.update', $courseA), [
            'name' => 'Admin Updated Course A',
            'description' => 'Updated by admin.',
            'duration' => 10,
            'fee' => 500,
            'difficulty' => 'Hard',
            'is_active' => 1,
        ])->assertRedirect(route('courses.show', $courseA));

        $this->assertDatabaseHas('courses', [
            'id' => $courseA->id,
            'name' => 'Admin Updated Course A',
        ]);

        $this->actingAs($admin)->delete(route('courses.destroy', $courseB))
            ->assertRedirect(route('courses.index'));
        $this->assertModelMissing($courseB);
    }

    public function test_course_seeder_creates_45_courses(): void
    {
        User::factory()->create();

        $this->seed(CourseSeeder::class);

        $this->assertDatabaseCount('courses', 45);
    }
}
