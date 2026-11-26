<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_web_index_renders_web_links_instead_of_api_urls(): void
    {
        $course = Course::factory()->create(['name' => 'Laravel Basics']);

        $response = $this->get(route('courses.index'));

        $response->assertOk();
        $response->assertSee($course->name);
        $response->assertSee(url("/courses/{$course->id}"), false);
        $response->assertSee(url("/courses/{$course->id}/edit"), false);
        $response->assertDontSee("/api/courses/{$course->id}", false);
    }

    public function test_course_web_show_and_edit_pages_render_properly(): void
    {
        $course = Course::factory()->create(['name' => 'PHP Deep Dive']);

        $showResponse = $this->get(route('courses.show', $course));
        $editResponse = $this->get(route('courses.edit', $course));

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

    public function test_course_web_crud_redirects_to_web_routes(): void
    {
        $payload = [
            'name' => 'Web Testing 101',
            'description' => 'Learn HTTP feature tests.',
            'duration' => 6,
            'fee' => 299.50,
            'difficulty' => 'Medium',
            'is_active' => 1,
        ];

        $storeResponse = $this->post(route('courses.store'), $payload);

        $course = Course::query()->where('name', 'Web Testing 101')->firstOrFail();

        $storeResponse->assertRedirect(url('/courses'));

        $updateResponse = $this->put(route('courses.update', $course), [
            ...$payload,
            'name' => 'Web Testing Updated',
        ]);

        $updateResponse->assertRedirect(url("/courses/{$course->id}"));
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Web Testing Updated',
        ]);

        $deleteResponse = $this->delete(route('courses.destroy', $course));

        $deleteResponse->assertRedirect(url('/courses'));
        $this->assertModelMissing($course);
    }
}
