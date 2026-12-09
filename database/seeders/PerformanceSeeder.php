<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Phase 6 performance dataset.
 *
 * Generates a few thousand requests across every form so the dashboards,
 * filters and reports can be measured the way they behave in production.
 * Rows are inserted in bulk (no model events), so this never touches the
 * production data: run it on a copy or a development database.
 *
 *   php artisan db:seed --class=PerformanceSeeder
 *   PERF_REQUESTS=5000 php artisan db:seed --class=PerformanceSeeder
 */
class PerformanceSeeder extends Seeder
{
    private const CHUNK = 500;

    public function run(): void
    {
        $total = max(1, (int) env('PERF_REQUESTS', 3000));

        $forms = ['socmed', 'layout', 'production', 'uzpost', 'uzpr', 'photo', 'softcopy', 'trademark'];
        $perForm = (int) ceil($total / count($forms));

        DB::transaction(function () use ($forms, $perForm) {
            foreach ($forms as $index => $form) {
                $this->seedForm($form, $perForm, $index);
            }
        });

        $this->command?->info("Seeded {$total} test requests across ".count($forms).' forms.');
    }

    private function seedForm(string $form, int $count, int $formIndex): void
    {
        $parents = [];
        $children = [];

        for ($i = 1; $i <= $count; $i++) {
            $requestId = strtoupper(substr($form, 0, 1)).$formIndex.str_pad((string) $i, 5, '0', STR_PAD_LEFT);

            // Spread the rows across the last 12 months so month/year filters
            // are exercised instead of returning a single bucket.
            $createdAt = now()->subDays(($i % 360))->toDateTimeString();
            $status = $i % 5;
            $produce = $i % 3 === 0 ? 'EMP-'.str_pad((string) ($i % 20), 3, '0', STR_PAD_LEFT) : null;

            if (in_array($form, ['socmed', 'layout', 'production', 'uzpost', 'uzpr', 'photo'], true)) {
                $parents[] = [
                    'request_id' => $requestId,
                    'email'      => Str::lower($requestId).'@example.edu.ph',
                    'department' => 'UCO',
                    'f_name'     => 'Perf',
                    'l_name'     => 'Requestor'.$i,
                    'middle'     => null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ];

                $children[] = $this->childRow($form, $requestId, $status, $produce, $createdAt);
            } else {
                $children[] = $this->formRow($form, $requestId, $status, $createdAt, $i);
            }
        }

        if ($parents !== []) {
            foreach (array_chunk($parents, self::CHUNK) as $chunk) {
                DB::table('requestors')->insert($chunk);
            }
        }

        $table = $this->childTable($form);

        foreach (array_chunk($children, self::CHUNK) as $chunk) {
            DB::table($table)->insert($chunk);
        }
    }

    private function childTable(string $form): string
    {
        return match ($form) {
            'socmed' => 'socmed_request_informations',
            'photo'  => 'photo_vid_request_informations',
            'softcopy' => 'soft_copy_requests',
            'trademark' => 'trademark_requests',
            default  => 'publishing_request_informaitons',
        };
    }

    /** Child row for a requestor-backed form. */
    private function childRow(string $form, string $requestId, int $status, ?string $produce, string $createdAt): array
    {
        $base = [
            'request_id' => $requestId,
            'status'     => (string) $status,
            'produce'    => $produce,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];

        return match ($form) {
            'socmed' => $base + [
                'purpose'      => 'Performance test post',
                'date_needed'  => now()->addDays($status + 1)->toDateString(),
                'category'     => 'poster',
                'specification' => 'socmed',
                'section'      => 'UCO',
                'approve'      => 'Supervisor',
            ],
            'photo' => $base + [
                'date_needed'      => now()->addDays($status + 2)->toDateString(),
                'category'         => $status % 2 === 0 ? 'photo' : 'video',
                'section'          => 'UCO',
                'approve'          => 'Supervisor',
                'venue'            => 'UCO Office',
                'event'            => 'Performance test event',
                'start_time'       => '09:00',
                'end_time'         => '10:00',
                'purpose_document' => 'Performance test coverage',
            ],
            default => $base + [
                'purpose'       => 'Performance test request',
                'date_needed'   => now()->addDays($status + 3)->toDateString(),
                'specification' => $form,
                'section'       => 'UCO',
                'approve'       => 'Supervisor',
            ],
        };
    }

    /** Row for a form that keeps everything in its own table. */
    private function formRow(string $form, string $requestId, int $status, string $createdAt, int $i): array
    {
        if ($form === 'softcopy') {
            return [
                'request_id'  => $requestId,
                'f_name'      => 'Perf',
                'l_name'      => 'Graduate'.$i,
                'middle_name' => null,
                'email'       => Str::lower($requestId).'@example.edu.ph',
                'year_level'  => '4th Year',
                'grad'        => null,
                'school_level' => 'College',
                'program'     => 'BS Information Technology',
                'number'      => '09170000000',
                'date_photo'  => now()->subDays($i % 200)->toDateString(),
                'id_attachment' => null,
                'token'       => 0,
                'status'      => $status % 3,
                'created_at'  => $createdAt,
                'updated_at'  => $createdAt,
            ];
        }

        return [
            'request_id'            => $requestId,
            'salutation'            => 'Mr.',
            'f_name'                => 'Perf',
            'middle_name'           => null,
            'l_name'                => 'Applicant'.$i,
            'category_requestor'    => 'Student',
            'position'              => 'Member',
            'department_org'        => 'UCO',
            'contact_number'        => '09170000000',
            'email'                 => Str::lower($requestId).'@example.edu.ph',
            'office_address'        => 'UCO Office',
            'trademark_to_use'      => 'Performance Mark',
            'date_to_use'           => now()->addDays($i % 90)->toDateString(),
            'category_trademark_use' => 'Print',
            'target_audience'       => 'Students',
            'materials_media'       => 'Poster',
            'location_use'          => 'Campus',
            'purpose_of_use'        => 'Performance test',
            'produce'               => null,
            'note'                  => null,
            'approved_by'           => null,
            'status'                => $status % 3,
            'token'                 => 0,
            'created_at'            => $createdAt,
            'updated_at'            => $createdAt,
        ];
    }
}
