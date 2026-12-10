<?php

namespace Tests\Feature;

use App\Models\LoginAudit;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rules\Password;
use Tests\TestCase;

/**
 * Phase 2 "done when": five wrong passwords lock you out, and an
 * unverified user can't enter.
 *
 * Tables are built by hand (same reason as NotificationTest: the existing
 * migrations contain MySQL-only SQL that sqlite cannot run).
 */
class LoginSecurityTest extends TestCase
{
    private const PASSWORD = 'Str0ng#Passw0rd';

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id')->nullable();
            $table->string('fullname')->default('');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('user_type')->default('user');
            $table->integer('verified')->default(0);
            $table->string('image')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('login_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->string('email');
            $table->string('event', 30);
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    private function makeUser(bool $verified = true): User
    {
        $user = User::create([
            'employee_id' => 'T-001',
            'fullname'    => 'Test Person',
            'email'       => 'person@example.com',
            'password'    => self::PASSWORD,
            'user_type'   => 'user',
            'verified'    => 0,
        ]);

        if ($verified) {
            $user->markEmailAsVerified();
        }

        return $user->fresh();
    }

    private function attempt(string $password)
    {
        return $this->post('/login', ['email' => 'person@example.com', 'password' => $password]);
    }

    public function test_five_wrong_passwords_lock_the_account_out(): void
    {
        $this->makeUser();

        for ($i = 0; $i < 5; $i++) {
            $this->attempt('wrong-password')->assertSessionHasErrors('email');
        }

        // Even the CORRECT password is refused while locked out
        $this->attempt(self::PASSWORD)->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_four_wrong_passwords_do_not_lock_out(): void
    {
        $this->makeUser();

        for ($i = 0; $i < 4; $i++) {
            $this->attempt('wrong-password');
        }

        $this->attempt(self::PASSWORD)->assertSessionDoesntHaveErrors();
        $this->assertAuthenticated();
    }

    public function test_pending_user_cannot_sign_in_or_open_protected_pages(): void
    {
        $user = $this->makeUser(verified: false);

        // Correct password, but the account is not activated yet.
        $this->attempt(self::PASSWORD)
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        // A stale session is signed out by the "active" middleware too.
        $this->actingAs($user)->get('/admin/dashboard')
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_public_signup_creates_an_inactive_viewer_account(): void
    {
        $this->post('/register', [
            'emp_id'   => 'UZ-9001',
            'name'     => 'New Person',
            'email'    => 'new.person@uz.edu.ph',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'email'     => 'new.person@uz.edu.ph',
            'user_type' => 'user',
            'verified'  => 0,
        ]);
    }

    public function test_signup_rejects_non_university_email(): void
    {
        $this->post('/register', [
            'emp_id'   => 'UZ-9002',
            'name'     => 'Outsider',
            'email'    => 'someone@gmail.com',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['email' => 'someone@gmail.com']);
    }

    public function test_register_page_opens_the_signup_panel(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Create your account')
            ->assertSee('Admin approval required');
    }

    public function test_admin_activates_a_pending_account(): void
    {
        $pending = $this->makeUser(verified: false);

        $admin = User::create([
            'employee_id' => 'A-001',
            'fullname'    => 'Admin Person',
            'email'       => 'admin@example.com',
            'password'    => self::PASSWORD,
            'user_type'   => 'admin',
            'verified'    => 0,
        ]);
        $admin->markEmailAsVerified();

        $this->actingAs($admin)
            ->from('/user/dashboard')
            ->put(route('user.activate', $pending->id))
            ->assertRedirect('/user/dashboard');

        $pending->refresh();
        $this->assertTrue($pending->isActive());
        $this->assertNotNull($pending->email_verified_at);
    }

    public function test_login_events_are_written_to_the_audit_log(): void
    {
        $this->makeUser();

        for ($i = 0; $i < 5; $i++) {
            $this->attempt('wrong-password');
        }
        $this->attempt(self::PASSWORD); // blocked

        $events = LoginAudit::pluck('event')->all();
        $this->assertSame(5, collect($events)->filter(fn ($e) => $e === 'login_failed')->count());
        $this->assertContains('lockout', $events);
        $this->assertContains('login_blocked', $events);
        $this->assertNotContains('login_success', $events);

        // The password is never stored
        $this->assertSame(0, LoginAudit::where('email', 'like', '%wrong-password%')->count());
    }

    public function test_successful_login_and_logout_are_audited(): void
    {
        $this->makeUser();

        $this->attempt(self::PASSWORD);
        $this->post('/logout');

        $events = LoginAudit::orderBy('id')->pluck('event')->all();
        $this->assertSame(['login_success', 'logout'], $events);
    }

    public function test_authenticated_activity_records_last_seen_at(): void
    {
        $user = $this->makeUser();

        Route::middleware(['web', 'auth'])->get('/_presence-check', fn () => 'ok');

        $this->actingAs($user)->get('/_presence-check')->assertOk();

        $this->assertNotNull($user->fresh()->last_seen_at);
    }

    public function test_logout_clears_last_seen_at_immediately(): void
    {
        $user = $this->makeUser();
        $user->forceFill(['last_seen_at' => now()])->save();

        $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));

        $this->assertNull($user->fresh()->last_seen_at);
    }

    public function test_weak_passwords_are_rejected_by_the_default_rule(): void
    {
        foreach (['Sh0rt!a', 'alllowercase1!', 'NoNumbers!!', 'NoSymbols123'] as $weak) {
            $this->assertTrue(
                Validator::make(['password' => $weak], ['password' => Password::default()])->fails(),
                "{$weak} should be rejected"
            );
        }

        $this->assertFalse(
            Validator::make(['password' => self::PASSWORD], ['password' => Password::default()])->fails()
        );
    }
}
