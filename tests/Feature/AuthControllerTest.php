<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_navbar_shows_register_and_login_only(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('register'), false);
        $response->assertSee(route('login'), false);
        $response->assertDontSee(route('logout'), false);
    }

    public function test_authenticated_navbar_shows_courses_students_and_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertSee(route('courses.index'), false);
        $response->assertSee(route('students.index'), false);
        $response->assertSee(route('logout'), false);
        $response->assertDontSee(route('login'), false);
        $response->assertDontSee(route('register'), false);
    }

    public function test_user_can_register_with_valid_data_default_role_and_hashed_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Staff Member',
            'email' => 'staff@example.com',
            'password' => 'Secret@123',
            'password_confirmation' => 'Secret@123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'staff@example.com')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertNotSame('Secret@123', $user->password);
        $this->assertTrue(Hash::check('Secret@123', $user->password));
    }

    /**
     * @param  array<string, string>  $payload
     * @param  array<int, string>  $errorFields
     */
    #[DataProvider('invalidRegistrationPayloads')]
    public function test_registration_validation_rejects_invalid_inputs(array $payload, array $errorFields): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->from(route('register'))->post('/register', $payload);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors($errorFields);
        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    /**
     * @return array<string, array{0: array<string, string>, 1: array<int, string>}>
     */
    public static function invalidRegistrationPayloads(): array
    {
        return [
            'missing fields' => [
                [],
                ['name', 'email', 'password'],
            ],
            'duplicate email' => [
                [
                    'name' => 'Duplicate',
                    'email' => 'existing@example.com',
                    'password' => 'Secret@123',
                    'password_confirmation' => 'Secret@123',
                ],
                ['email'],
            ],
            'invalid email' => [
                [
                    'name' => 'Invalid Email',
                    'email' => 'not-an-email',
                    'password' => 'Secret@123',
                    'password_confirmation' => 'Secret@123',
                ],
                ['email'],
            ],
            'mismatched password' => [
                [
                    'name' => 'Mismatch',
                    'email' => 'mismatch@example.com',
                    'password' => 'Secret@123',
                    'password_confirmation' => 'Different@123',
                ],
                ['password'],
            ],
        ];
    }

    public function test_user_can_login_with_valid_credentials_and_session_is_regenerated(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'Secret@123',
        ]);

        $this->get(route('login'));
        $previousSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => 'login@example.com',
            'password' => 'Secret@123',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($previousSessionId, session()->getId());
    }

    public function test_invalid_login_rejects_wrong_password_or_unknown_email_with_generic_error(): void
    {
        User::factory()->create([
            'email' => 'known@example.com',
            'password' => 'Secret@123',
        ]);

        $wrongPasswordResponse = $this->from(route('login'))->post('/login', [
            'email' => 'known@example.com',
            'password' => 'WrongPassword',
        ]);

        $unknownEmailResponse = $this->from(route('login'))->post('/login', [
            'email' => 'unknown@example.com',
            'password' => 'WrongPassword',
        ]);

        $wrongPasswordResponse->assertRedirect(route('login'));
        $wrongPasswordResponse->assertSessionHasErrors('email');
        $unknownEmailResponse->assertRedirect(route('login'));
        $unknownEmailResponse->assertSessionHasErrors('email');
        $this->assertSame(
            session('errors')->first('email'),
            'The provided credentials do not match our records.'
        );
        $this->assertGuest();
    }

    public function test_logout_invalidates_session_regenerates_token_and_blocks_protected_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        $previousToken = session()->token();

        $logoutResponse = $this->post(route('logout'));

        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNotSame($previousToken, session()->token());

        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));
    }

    public function test_admin_seeder_creates_admin_user_with_hashed_password(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('Admin@123', $admin->password));
        $this->assertTrue(Auth::attempt([
            'email' => 'admin@example.com',
            'password' => 'Admin@123',
        ]));
    }
}
