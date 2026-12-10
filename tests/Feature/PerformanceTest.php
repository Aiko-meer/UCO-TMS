<?php

namespace Tests\Feature;

use App\Models\Photo_vid_request_informations;
use App\Models\Publishing_request_informaitons;
use App\Models\Requestor;
use App\Models\Socmed_request_information;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Phase 6 regression guard: the notification feed must not run one query per
 * notification. The read flag used to be fetched with hasReadNotification()
 * inside the per-row loop, so a busy feed issued hundreds of queries.
 */
class PerformanceTest extends TestCase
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
            $table->string('user_type')->default('admin');
            $table->integer('verified')->default(1);
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('requestors', function (Blueprint $table) {
            $table->id();
            $table->string('request_id')->unique();
            $table->string('email')->nullable();
            $table->string('f_name')->nullable();
            $table->string('l_name')->nullable();
            $table->string('middle')->nullable();
            $table->string('department')->nullable();
            $table->timestamps();
        });

        Schema::create('socmed_request_informations', function (Blueprint $table) {
            $table->id();
            $table->string('request_id');
            $table->string('status')->default('0');
            $table->string('specification')->nullable();
            $table->string('category')->nullable();
            $table->timestamps();
        });

        Schema::create('publishing_request_informaitons', function (Blueprint $table) {
            $table->id();
            $table->string('request_id');
            $table->string('status')->default('0');
            $table->string('specification')->nullable();
            $table->string('category')->nullable();
            $table->timestamps();
        });

        Schema::create('photo_vid_request_informations', function (Blueprint $table) {
            $table->id();
            $table->string('request_id');
            $table->string('status')->default('0');
            $table->string('category')->nullable();
            $table->timestamps();
        });

        Schema::create('notification_reads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('notification_key');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'notification_key']);
        });
    }

    private function seedRequests(int $count, int $offset = 0): void
    {
        for ($i = 1; $i <= $count; $i++) {
            $requestId = 'soc'.($offset + $i);

            Requestor::create([
                'request_id' => $requestId,
                'email'      => $requestId.'@uz.edu.ph',
                'f_name'     => 'Requestor',
                'l_name'     => $requestId,
                'department' => 'UCO',
            ]);

            Socmed_request_information::create([
                'request_id'    => $requestId,
                'status'        => '0',
                'specification' => 'socmed',
                'category'      => 'poster',
            ]);
        }
    }

    private function feedQueryCount(User $user): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        app(NotificationService::class)->forUser($user);

        $count = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $count;
    }

    public function test_notification_feed_query_count_does_not_grow_with_rows(): void
    {
        $user = User::create([
            'fullname'    => 'Feed Admin',
            'email'       => 'feed@uz.edu.ph',
            'password'    => bcrypt('secret'),
            'user_type'   => 'admin',
            'employee_id' => 'EMP-FEED',
            'verified'    => 1,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->seedRequests(30);
        $smallFeed = $this->feedQueryCount($user);

        $this->seedRequests(30, offset: 30);
        $largeFeed = $this->feedQueryCount($user);

        $this->assertLessThanOrEqual(
            $smallFeed + 1,
            $largeFeed,
            "The feed ran {$largeFeed} queries for 60 rows vs {$smallFeed} for 30 - an N+1 query was reintroduced."
        );

        $service = app(NotificationService::class);
        $this->assertSame(60, $service->totalCount($user));
        $this->assertSame(60, $service->unreadCount($user));
    }

    public function test_read_state_is_loaded_once_for_the_whole_feed(): void
    {
        $user = User::create([
            'fullname'    => 'Feed Admin',
            'email'       => 'feed2@uz.edu.ph',
            'password'    => bcrypt('secret'),
            'user_type'   => 'admin',
            'employee_id' => 'EMP-FEED2',
            'verified'    => 1,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->seedRequests(20);
        $service = app(NotificationService::class);
        $service->markRead($user, 'socmed:soc1');

        DB::flushQueryLog();
        DB::enableQueryLog();
        $items = $service->forUser($user->fresh());
        $queries = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertSame(1, $items->where('read', true)->count());
        $this->assertSame(19, $items->where('read', false)->count());

        // requestor + child + read keys + up to two schema probes.
        $this->assertLessThanOrEqual(8, $queries, "Reading the feed took {$queries} queries for 20 rows.");
    }
}
