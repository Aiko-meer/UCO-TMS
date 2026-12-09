<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 6: indexes for the columns the dashboards, tracking lookup, reports
 * and notification feed filter on.
 *
 * Every index is created only when it is missing, so this migration is safe to
 * run on a database where some indexes were added by hand, and safe in both
 * MySQL and SQLite.
 */
return new class extends Migration
{
    /**
     * table => [index name => columns]
     *
     * @var array<string, array<string, string[]>>
     */
    private array $indexes = [
        'users' => [
            'users_email_index'       => ['email'],
            'users_employee_id_index' => ['employee_id'],
            'users_user_type_index'   => ['user_type'],
        ],
        'requestors' => [
            'requestors_request_id_index'    => ['request_id'],
            'requestors_email_index'         => ['email'],
            'requestors_l_name_index'        => ['l_name'],
            'requestors_created_at_index'    => ['created_at'],
            'requestors_email_l_name_index'  => ['email', 'l_name'],
        ],
        'socmed_request_informations' => [
            'socmed_request_id_index'     => ['request_id'],
            'socmed_status_index'         => ['status'],
            'socmed_specification_index'  => ['specification'],
            'socmed_produce_index'        => ['produce'],
            'socmed_created_at_index'     => ['created_at'],
        ],
        'publishing_request_informaitons' => [
            'publishing_request_id_index'         => ['request_id'],
            'publishing_specification_index'      => ['specification'],
            'publishing_status_index'             => ['status'],
            'publishing_produce_index'            => ['produce'],
            'publishing_created_at_index'         => ['created_at'],
            'publishing_spec_status_index'        => ['specification', 'status'],
            'publishing_spec_produce_index'       => ['specification', 'produce'],
        ],
        'photo_vid_request_informations' => [
            'photo_request_id_index'  => ['request_id'],
            'photo_category_index'    => ['category'],
            'photo_status_index'      => ['status'],
            'photo_produce_index'     => ['produce'],
            'photo_created_at_index'  => ['created_at'],
        ],
        'soft_copy_requests' => [
            'softcopy_request_id_index'  => ['request_id'],
            'softcopy_status_index'      => ['status'],
            'softcopy_created_at_index'  => ['created_at'],
            'softcopy_email_l_name_index' => ['email', 'l_name'],
        ],
        'trademark_requests' => [
            'trademark_request_id_index'  => ['request_id'],
            'trademark_status_index'      => ['status'],
            'trademark_created_at_index'  => ['created_at'],
            'trademark_email_l_name_index' => ['email', 'l_name'],
        ],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($indexes as $name => $columns) {
                if (Schema::hasIndex($table, $name)) {
                    continue;
                }

                Schema::table($table, function (Blueprint $blueprint) use ($name, $columns) {
                    $blueprint->index($columns, $name);
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($indexes as $name => $columns) {
                if (! Schema::hasIndex($table, $name)) {
                    continue;
                }

                Schema::table($table, function (Blueprint $blueprint) use ($name) {
                    $blueprint->dropIndex($name);
                });
            }
        }
    }
};
