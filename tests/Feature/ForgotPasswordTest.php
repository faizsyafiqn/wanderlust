<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ForgotPasswordTest extends TestCase
{
    private User $activeUser;
    private User $suspendedUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createTestSchema();
        $this->seedUsers();
    }

    private function createTestSchema(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');

        // Mirror production db_wanderlust.users schema (id_user PK, no remember_token column)
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('google_id')->nullable();
            $table->string('foto_profil')->nullable();
            $table->string('password');
            $table->string('role');
            $table->string('status')->default('aktif');
            $table->text('alasan_pemblokiran')->nullable();
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        // Apply the actual password_reset_tokens migration
        $migration = require database_path('migrations/2026_12_13_000001_create_password_reset_tokens_table.php');
        $migration->up();
    }

    private function seedUsers(): void
    {
        $this->activeUser = User::create([
            'name' => 'Budi Wisatawan',
            'email' => 'budi@wanderlust.test',
            'password' => Hash::make('OldPassword123'),
            'role' => 'wisatawan',
            'status' => 'aktif',
        ]);

        $this->suspendedUser = User::create([
            'name' => 'Akun Ditangguhkan',
            'email' => 'suspended@wanderlust.test',
            'password' => Hash::make('OldPassword123'),
            'role' => 'wisatawan',
            'status' => 'suspended',
            'alasan_pemblokiran' => 'Terindikasi melakukan spam transaksi.',
        ]);
    }

    public function test_password_reset_routes_exist_and_login_links_to_forgot_password(): void
    {
        $this->assertTrue(Route::has('password.request'));
        $this->assertTrue(Route::has('password.email'));
        $this->assertTrue(Route::has('password.reset'));
        $this->assertTrue(Route::has('password.update'));

        $response = $this->get(route('login'));
        $response->assertOk();
        $response->assertSee('href="' . route('password.request') . '"', false);
        $response->assertDontSee('href="#"', false);
    }

    public function test_forgot_password_page_renders_with_consistent_branding(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertOk();
        $response->assertSee('Forgot your password?');
        $response->assertSee('#076F82');
        $response->assertSee('#055666');
        $response->assertSee('Plus Jakarta Sans');
        $response->assertSee(route('password.email'), false);
        $response->assertSee(route('login'), false);
    }

    public function test_forgot_password_validates_required_and_valid_email(): void
    {
        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => ''])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors('email');

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'not-an-email'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors('email');
    }

    public function test_forgot_password_rejects_unregistered_email(): void
    {
        Notification::fake();

        $response = $this->from(route('password.request'))
            ->post(route('password.email'), [
                'email' => 'tidak-ada@wanderlust.test',
            ]);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasErrors('email');
        Notification::assertNothingSent();
        $this->assertSame(0, DB::table('password_reset_tokens')->count());
    }

    public function test_suspended_user_cannot_request_password_reset_link(): void
    {
        Notification::fake();

        $response = $this->from(route('password.request'))
            ->followingRedirects()
            ->post(route('password.email'), [
                'email' => $this->suspendedUser->email,
            ]);

        $response->assertOk();
        $response->assertSee('Akun Anda ditangguhkan sehingga tidak dapat melakukan reset password.');
        $response->assertSee('Terindikasi melakukan spam transaksi.');

        Notification::assertNothingSent();
        $this->assertSame(0, DB::table('password_reset_tokens')->count());
    }

    public function test_active_user_can_request_reset_link_and_sees_log_hint_when_mailer_is_log(): void
    {
        Notification::fake();
        config(['mail.default' => 'log']);

        $response = $this->from(route('password.request'))
            ->post(route('password.email'), [
                'email' => $this->activeUser->email,
            ]);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHas('status');
        $response->assertSessionHas('mail_log_hint');

        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => $this->activeUser->email,
        ]);

        Notification::assertSentTo($this->activeUser, ResetPasswordNotification::class, function ($notification) {
            return is_string($notification->token) && strlen($notification->token) >= 32;
        });
    }

    public function test_mail_mailer_log_writes_clean_reset_url_to_log(): void
    {
        config(['mail.default' => 'log']);

        Log::shouldReceive('info')
            ->once()
            ->withArgs(function (string $message): bool {
                return str_contains($message, '[Wanderlust Password Reset]')
                    && str_contains($message, $this->activeUser->email)
                    && str_contains($message, '/reset-password/');
            });

        // Allow Laravel's log mail transport to call debug/info on its logger channel as well
        Log::shouldReceive('debug')->zeroOrMoreTimes();
        Log::shouldReceive('channel')->zeroOrMoreTimes()->andReturnSelf();

        $response = $this->from(route('password.request'))
            ->post(route('password.email'), [
                'email' => $this->activeUser->email,
            ]);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHas('status');
    }

    public function test_reset_password_form_renders_token_email_and_password_toggle(): void
    {
        $response = $this->get(route('password.reset', [
            'token' => 'sample-token-123',
            'email' => $this->activeUser->email,
        ]));

        $response->assertOk();
        $response->assertSee('Set a new password');
        $response->assertSee('sample-token-123');
        $response->assertSee($this->activeUser->email);
        $response->assertSee("togglePassword('password')", false);
        $response->assertSee("togglePassword('password_confirmation')", false);
        $response->assertSee('#076F82');
        $response->assertSee('Plus Jakarta Sans');
    }

    public function test_reset_password_validates_password_length_and_confirmation(): void
    {
        $token = Password::createToken($this->activeUser);

        // Password too short (< 8)
        $this->from(route('password.reset', ['token' => $token, 'email' => $this->activeUser->email]))
            ->post(route('password.update'), [
                'token' => $token,
                'email' => $this->activeUser->email,
                'password' => 'short12',
                'password_confirmation' => 'short12',
            ])
            ->assertSessionHasErrors('password');

        // Password confirmation mismatch
        $this->from(route('password.reset', ['token' => $token, 'email' => $this->activeUser->email]))
            ->post(route('password.update'), [
                'token' => $token,
                'email' => $this->activeUser->email,
                'password' => 'NewPassword123',
                'password_confirmation' => 'DifferentPass123',
            ])
            ->assertSessionHasErrors('password');

        // Original password unchanged
        $this->assertTrue(Hash::check('OldPassword123', $this->activeUser->fresh()->password));
    }

    public function test_full_end_to_end_password_reset_works_with_id_user_and_allows_login(): void
    {
        Notification::fake();

        // Step 1: Request reset link
        $this->post(route('password.email'), [
            'email' => $this->activeUser->email,
        ])->assertSessionHas('status');

        $capturedToken = null;
        Notification::assertSentTo($this->activeUser, ResetPasswordNotification::class, function ($notification) use (&$capturedToken) {
            $capturedToken = $notification->token;
            return true;
        });

        $this->assertNotNull($capturedToken);

        // Step 2: Submit new password
        $resetResponse = $this->post(route('password.update'), [
            'token' => $capturedToken,
            'email' => $this->activeUser->email,
            'password' => 'WanderlustBaru2026',
            'password_confirmation' => 'WanderlustBaru2026',
        ]);

        $resetResponse->assertRedirect(route('login'));
        $resetResponse->assertSessionHas('status', 'Password Anda berhasil diperbarui. Silakan masuk menggunakan password baru.');

        // Step 3: Verify login page displays the success message
        $loginPage = $this->withSession(['status' => 'Password Anda berhasil diperbarui. Silakan masuk menggunakan password baru.'])
            ->get(route('login'));
        $loginPage->assertSee('Password Anda berhasil diperbarui. Silakan masuk menggunakan password baru.');

        // Step 4: Verify password was hashed & updated via id_user and token was deleted
        $freshUser = $this->activeUser->fresh();
        $this->assertTrue(Hash::check('WanderlustBaru2026', $freshUser->password));
        $this->assertFalse(Hash::check('OldPassword123', $freshUser->password));
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => $this->activeUser->email,
        ]);

        // Step 5: Reusing the same token must fail
        $reuseResponse = $this->from(route('password.reset', ['token' => $capturedToken]))
            ->post(route('password.update'), [
                'token' => $capturedToken,
                'email' => $this->activeUser->email,
                'password' => 'AnotherPassword123',
                'password_confirmation' => 'AnotherPassword123',
            ]);
        $reuseResponse->assertSessionHasErrors('email');

        // Step 6: User can authenticate with LoginController using the new password
        $loginAttempt = $this->post(route('login.auth'), [
            'email' => $this->activeUser->email,
            'password' => 'WanderlustBaru2026',
        ]);
        $loginAttempt->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($freshUser);
    }

    public function test_suspended_user_cannot_complete_reset_even_with_existing_token(): void
    {
        // Simulate token created before user was suspended
        $token = Password::createToken($this->suspendedUser);

        $response = $this->from(route('password.reset', ['token' => $token, 'email' => $this->suspendedUser->email]))
            ->followingRedirects()
            ->post(route('password.update'), [
                'token' => $token,
                'email' => $this->suspendedUser->email,
                'password' => 'NewPassword123',
                'password_confirmation' => 'NewPassword123',
            ]);

        $response->assertOk();
        $response->assertSee('Akun Anda ditangguhkan sehingga tidak dapat melakukan reset password.');
        $response->assertSee('Terindikasi melakukan spam transaksi.');

        // Password must remain unchanged and token cleaned up
        $this->assertTrue(Hash::check('OldPassword123', $this->suspendedUser->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => $this->suspendedUser->email,
        ]);
    }
}
