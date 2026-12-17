<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Database\Seeders\StudentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_cannot_access_student_routes(): void
    {
        $student = Student::factory()->create();

        $this->get(route('students.index'))->assertRedirect(route('login'));
        $this->get(route('students.data'))->assertRedirect(route('login'));
        $this->getJson(route('students.data'))->assertUnauthorized();
        $this->get(route('students.create'))->assertRedirect(route('login'));
        $this->post(route('students.store'), [])->assertRedirect(route('login'));
        $this->get(route('students.show', $student))->assertRedirect(route('login'));
        $this->get(route('students.edit', $student))->assertRedirect(route('login'));
        $this->put(route('students.update', $student), [])->assertRedirect(route('login'));
        $this->delete(route('students.destroy', $student))->assertRedirect(route('login'));
    }

    public function test_student_web_index_renders_empty_table_shell_without_student_records(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Should Not Render In Blade']);

        $response = $this->actingAs($user)->get(route('students.index'));

        $response->assertOk();
        $response->assertSee('id="student-search"', false);
        $response->assertSee('id="student-table-body"', false);
        $response->assertSee('id="student-pagination"', false);
        $response->assertSee('id="student-previous"', false);
        $response->assertSee('id="student-next"', false);
        $response->assertSee('js/students.js', false);
        $response->assertDontSee($student->name);
    }

    public function test_student_data_endpoint_paginates_results_with_current_and_last_page(): void
    {
        $user = User::factory()->create();
        Student::factory()->count(25)->create();

        $pageOneResponse = $this->actingAs($user)->getJson(route('students.data', ['page' => 1]));

        $pageOneResponse->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 3);

        $pageTwoResponse = $this->actingAs($user)->getJson(route('students.data', ['page' => 2]));

        $pageTwoResponse->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 3);

        $pageThreeResponse = $this->actingAs($user)->getJson(route('students.data', ['page' => 3]));

        $pageThreeResponse->assertOk()
            ->assertJsonCount(5, 'students')
            ->assertJsonPath('current_page', 3)
            ->assertJsonPath('last_page', 3);
    }

    public function test_student_data_endpoint_filters_by_search_and_resets_pagination(): void
    {
        $user = User::factory()->create();
        Student::factory()->count(12)->create(['name' => 'Alice Example']);
        $matching = Student::factory()->create(['name' => 'John Searchable']);

        $response = $this->actingAs($user)->getJson(route('students.data', [
            'search' => 'John',
            'page' => 1,
        ]));

        $response->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.id', $matching->id)
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);
    }

    public function test_student_data_endpoint_returns_empty_list_when_no_students_match(): void
    {
        $user = User::factory()->create();
        Student::factory()->create(['name' => 'Jane Doe']);

        $response = $this->actingAs($user)->getJson(route('students.data', [
            'search' => 'NonExistentStudent',
            'page' => 1,
        ]));

        $response->assertOk()
            ->assertExactJson([
                'students' => [],
                'current_page' => 1,
                'last_page' => 1,
            ]);
    }

    public function test_student_web_show_and_edit_pages_render_properly(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Jane Doe']);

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

    public function test_student_seeder_creates_47_students_spanning_5_pages(): void
    {
        $user = User::factory()->create();

        $this->seed(StudentSeeder::class);

        $this->assertDatabaseCount('students', 47);

        $this->actingAs($user)->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 5);
    }
}
