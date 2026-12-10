<?php

namespace Tests\Feature;

use App\Models\Publishing_request_informaitons;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Phase 3 "done when": a user who opens a page outside their role gets a 403,
 * and a team member who types another member's request ID cannot change it.
 *
 * Tables are built by hand for the same reason as NotificationTest: the real
 * migrations contain MySQL-only statements that sqlite cannot run.
 */
class PermissionTest extends TestCase
{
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
            $table->integer('verified')->default(1);
            $table->string('image')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('publishing_request_informaitons', function (Blueprint $table) {
            $table->id();
            $table->string('request_id');
            $table->string('specification');
            $table->string('status')->default('0');
            $table->string('produce')->nullable();
            $table->integer('token')->default(0);
            $table->timestamps();
        });
    }

    private function user(string $type, string $employeeId = 'EMP-1'): User
    {
        $user = User::create([
            'employee_id' => $employeeId,
            'fullname'    => ucfirst($type).' Person',
            'email'       => $type.'-'.$employeeId.'@uz.edu.ph',
            'password'    => bcrypt('Str0ng#Passw0rd'),
            'user_type'   => $type,
            'verified'    => 1,
        ]);

        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }

    private function layoutRequest(string $requestId = 'lay001', ?string $assignedTo = null): Publishing_request_informaitons
    {
        return Publishing_request_informaitons::create([
            'request_id'    => $requestId,
            'specification' => 'layout',
            'status'        => $assignedTo ? '2' : '0',
            'produce'       => $assignedTo,
        ]);
    }

    public function test_guest_is_sent_to_login_not_into_the_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/user/dashboard')->assertRedirect(route('login'));
    }

    public function test_role_middleware_blocks_pages_outside_the_accounts_role(): void
    {
        // Admin-only user management.
        $content = $this->user('content_team', 'EMP-CONTENT');
        $this->actingAs($content)->get('/user/dashboard')->assertForbidden();

        // Yearbook dashboards are closed to both office teams.
        $creative = $this->user('creative_team', 'EMP-CREATIVE');
        $this->actingAs($creative)->get('/softcopyrequest/dashboard')->assertForbidden();

        // Creative dashboards are closed to the content team.
        $this->actingAs($content)->get('/layoutservices/dashboard')->assertForbidden();
    }

    public function test_exports_require_the_supervisor_role(): void
    {
        $content = $this->user('content_team', 'EMP-CONTENT');
        $this->actingAs($content)->get('/photography/export')->assertForbidden();

        $creative = $this->user('creative_team', 'EMP-CREATIVE');
        $this->actingAs($creative)->get('/layoutservices/archive/export')->assertForbidden();
    }

    public function test_a_member_cannot_take_a_request_already_assigned_to_someone_else(): void
    {
        $this->layoutRequest('lay001', 'EMP-OTHER');

        $member = $this->user('creative_team', 'EMP-ME');

        $this->actingAs($member)
            ->put('/layoutservices/dashboard/taketask/lay001')
            ->assertForbidden();

        $this->assertSame(
            'EMP-OTHER',
            Publishing_request_informaitons::where('request_id', 'lay001')->value('produce'),
            'A denied take must not reassign the request'
        );
    }

    public function test_a_member_cannot_finish_another_members_task(): void
    {
        $this->layoutRequest('lay002', 'EMP-OTHER');

        $member = $this->user('creative_team', 'EMP-ME');

        $this->actingAs($member)
            ->put('/layoutservices/dashboard/mark-done/lay002')
            ->assertForbidden();
    }

    public function test_the_assigned_member_can_work_on_their_own_request(): void
    {
        $this->layoutRequest('lay003', 'EMP-ME');

        $member = $this->user('creative_team', 'EMP-ME');

        $this->actingAs($member)
            ->put('/layoutservices/dashboard/mark-done/lay003')
            ->assertRedirect();

        $this->assertSame(
            '1',
            (string) Publishing_request_informaitons::where('request_id', 'lay003')->value('status'),
            'The assigned member should be able to finish their own task'
        );
    }

    public function test_a_member_can_take_an_unassigned_request(): void
    {
        $this->layoutRequest('lay004');

        $member = $this->user('creative_team', 'EMP-ME');

        $this->actingAs($member)
            ->put('/layoutservices/dashboard/taketask/lay004')
            ->assertRedirect();

        $this->assertSame(
            'EMP-ME',
            Publishing_request_informaitons::where('request_id', 'lay004')->value('produce')
        );
    }
}
