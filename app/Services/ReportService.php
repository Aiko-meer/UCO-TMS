<?php

namespace App\Services;

use App\Models\Photo_vid_request_informations;
use App\Models\Publishing_request_informaitons;
use App\Models\Requestor;
use App\Models\Socmed_request_information;
use App\Models\Soft_copy_requests;
use App\Models\TrademarkRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Builds the unified audit report across every request form.
 *
 * Each form keeps its own status codes (e.g. a completed layout request is 1,
 * a posted social media request is 2), so this service translates every child
 * row into one canonical set of statuses: pending, in_progress, for_approval,
 * completed and rejected. That lets the report filter by status once while
 * still showing accurate labels per form.
 */
class ReportService
{
    /** Canonical statuses shown on the report. */
    public const STATUSES = [
        'pending'      => ['label' => 'Pending', 'badge' => 'warning'],
        'in_progress'  => ['label' => 'In Progress', 'badge' => 'info'],
        'for_approval' => ['label' => 'For Approval', 'badge' => 'accent'],
        'completed'    => ['label' => 'Completed', 'badge' => 'success'],
        'rejected'     => ['label' => 'Rejected', 'badge' => 'danger'],
    ];

    /* Raw status code => canonical status, per form family. */
    private const CONTENT_STATUS = [
        0 => 'pending',
        1 => 'in_progress',
        2 => 'completed',
        3 => 'rejected',
    ];

    private const CREATIVE_STATUS = [
        0 => 'pending',
        1 => 'completed',
        2 => 'in_progress',
        3 => 'rejected',
        4 => 'for_approval',
    ];

    private const TEAM_STATUS = [
        0 => 'pending',
        1 => 'completed',
        2 => 'rejected',
    ];

    private const CONTENT_ROLES  = ['content_team', 'content_admin', 'admin', 'superadmin'];
    private const CREATIVE_ROLES = ['creative_team', 'creative_admin', 'admin', 'superadmin'];
    private const YEARBOOK_ROLES = ['yearbook_team', 'admin', 'superadmin'];
    private const ADMIN_ROLES    = ['admin', 'superadmin'];

    /**
     * Every form the report understands.
     *
     * "source" = requestor means the row lives in a child table linked to a
     * Requestor row (requestor name, email and department live there).
     * "source" = model means the form stores everything in one table.
     */
    private const FORMS = [
        'socmed' => [
            'label'      => 'Social Media',
            'source'     => 'requestor',
            'relation'   => 'socmed',
            'status_map' => self::CONTENT_STATUS,
            'roles'      => self::CONTENT_ROLES,
        ],
        'photography' => [
            'label'      => 'Photography',
            'source'     => 'requestor',
            'relation'   => 'photo',
            'categories' => ['photo', 'audio', 'soft copy', 'soft Copy'],
            'status_map' => self::CONTENT_STATUS,
            'roles'      => self::CONTENT_ROLES,
        ],
        'video' => [
            'label'      => 'Video',
            'source'     => 'requestor',
            'relation'   => 'photo',
            'categories' => ['vid', 'video', 'videography'],
            'status_map' => self::CONTENT_STATUS,
            'roles'      => self::CONTENT_ROLES,
        ],
        'layout' => [
            'label'         => 'Layout',
            'source'        => 'requestor',
            'relation'      => 'publishing',
            'specification' => 'layout',
            'status_map'    => self::CREATIVE_STATUS,
            'roles'         => self::CREATIVE_ROLES,
        ],
        'production' => [
            'label'         => 'Production',
            'source'        => 'requestor',
            'relation'      => 'publishing',
            'specification' => 'production',
            'status_map'    => self::CREATIVE_STATUS,
            'roles'         => self::CREATIVE_ROLES,
        ],
        'uzpost' => [
            'label'         => 'UZ Post',
            'source'        => 'requestor',
            'relation'      => 'publishing',
            'specification' => 'uzpost',
            'status_map'    => self::CREATIVE_STATUS,
            'roles'         => self::CREATIVE_ROLES,
        ],
        'uzpr' => [
            'label'         => 'UZ PR',
            'source'        => 'requestor',
            'relation'      => 'publishing',
            'specification' => 'uzpr',
            'status_map'    => self::CREATIVE_STATUS,
            'roles'         => self::CREATIVE_ROLES,
        ],
        'softcopy' => [
            'label'      => 'Soft Copy',
            'source'     => 'model',
            'model'      => Soft_copy_requests::class,
            'status_map' => self::TEAM_STATUS,
            'roles'      => self::YEARBOOK_ROLES,
        ],
        'trademark' => [
            'label'      => 'Trademark',
            'source'     => 'model',
            'model'      => TrademarkRequest::class,
            'status_map' => self::TEAM_STATUS,
            'roles'      => self::ADMIN_ROLES,
        ],
    ];

    /** Forms the given role may audit. Admin and superadmin see everything. */
    public function formsFor(?string $userType): array
    {
        if (in_array($userType, self::ADMIN_ROLES, true)) {
            return self::FORMS;
        }

        return array_filter(
            self::FORMS,
            fn (array $form) => in_array($userType, $form['roles'], true)
        );
    }

    /**
     * Collect the report rows for the given forms and filters.
     *
     * @param  string[]     $formKeys
     * @param  string|null  $status    canonical status key
     * @param  int|null     $month     1-12
     * @param  int|null     $year
     * @return array{rows: Collection, status_totals: array, form_totals: array}
     */
    public function build(array $formKeys, ?string $status, ?int $month, ?int $year): array
    {
        $rows = collect();

        foreach ($formKeys as $key) {
            if (! isset(self::FORMS[$key])) {
                continue;
            }

            $rows = $rows->concat($this->rowsFor($key, self::FORMS[$key], $status, $month, $year));
        }

        $rows = $rows
            ->sortByDesc(fn (array $row) => $row['requested_at']?->getTimestamp() ?? 0)
            ->values();

        $statusTotals = [];
        foreach (array_keys(self::STATUSES) as $statusKey) {
            $statusTotals[$statusKey] = $rows->where('status_key', $statusKey)->count();
        }

        $formTotals = [];
        foreach ($formKeys as $key) {
            $formTotals[$key] = $rows->where('form_key', $key)->count();
        }

        return [
            'rows'          => $rows,
            'status_totals' => $statusTotals,
            'form_totals'   => $formTotals,
        ];
    }

    /* ---------------------------------------------------------------------
     | Row collection
     | ------------------------------------------------------------------- */

    private function rowsFor(string $key, array $config, ?string $status, ?int $month, ?int $year): Collection
    {
        return ($config['source'] ?? 'requestor') === 'model'
            ? $this->modelRows($key, $config, $status, $month, $year)
            : $this->requestorRows($key, $config, $status, $month, $year);
    }

    /** Forms stored in a child table next to a Requestor row. */
    private function requestorRows(string $key, array $config, ?string $status, ?int $month, ?int $year): Collection
    {
        $relation = $config['relation'];

        $constrain = function (Builder $query) use ($config, $status, $month, $year) {
            $this->applyChildFilters($query, $config, $status, $month, $year);
        };

        return Requestor::query()
            ->with([$relation, $relation . '.user:employee_id,fullname'])
            ->whereHas($relation, $constrain)
            ->get()
            ->map(function (Requestor $requestor) use ($key, $config) {
                $info = $requestor->{$config['relation']};

                return $info ? $this->makeRow($key, $config, $info, $requestor) : null;
            })
            ->filter()
            ->values();
    }

    /** Forms stored entirely in their own table. */
    private function modelRows(string $key, array $config, ?string $status, ?int $month, ?int $year): Collection
    {
        /** @var class-string $model */
        $model = $config['model'];

        $query = $model::query();

        if ($status !== null) {
            $query->whereIn('status', $this->statusCodes($config, $status));
        }

        $query
            ->when($year, fn (Builder $q) => $q->whereYear('created_at', $year))
            ->when($month, fn (Builder $q) => $q->whereMonth('created_at', $month));

        return $query->get()
            ->map(fn ($info) => $this->makeRow($key, $config, $info))
            ->values();
    }

    private function applyChildFilters(Builder $query, array $config, ?string $status, ?int $month, ?int $year): void
    {
        if (isset($config['specification'])) {
            $query->where('specification', $config['specification']);
        }

        if (! empty($config['categories'])) {
            $query->whereIn('category', $config['categories']);
        }

        if ($status !== null) {
            $query->whereIn('status', $this->statusCodes($config, $status));
        }

        if ($year) {
            $query->whereYear('created_at', $year);
        }

        if ($month) {
            $query->whereMonth('created_at', $month);
        }
    }

    /** Raw status codes in a form family that map to one canonical status. */
    private function statusCodes(array $config, string $status): array
    {
        return array_keys(array_filter(
            $config['status_map'],
            fn (string $mapped) => $mapped === $status
        ));
    }

    /* ---------------------------------------------------------------------
     | Row shape
     | ------------------------------------------------------------------- */

    private function makeRow(string $key, array $config, $info, ?Requestor $requestor = null): array
    {
        $statusCode = (int) ($info->status ?? 0);
        $statusKey  = $config['status_map'][$statusCode] ?? null;
        $status     = $statusKey ? self::STATUSES[$statusKey] : null;

        $row = [
            'form_key'     => $key,
            'form'         => $config['label'],
            'reference'    => (string) ($info->request_id ?? ''),
            'requestor'    => '',
            'email'        => '',
            'unit'         => '',
            'details'      => '',
            'requested_at' => $info->created_at,
            'needed_on'    => '',
            'status_key'   => $statusKey ?? 'unknown',
            'status'       => $status['label'] ?? 'Unknown',
            'status_badge' => $status['badge'] ?? 'secondary',
            'handled_by'   => '',
        ];

        return match ($key) {
            'socmed' => array_replace($row, [
                'requestor'  => $this->personName($requestor),
                'email'      => (string) ($requestor?->email ?? ''),
                'unit'       => (string) ($requestor?->department ?? ''),
                'details'    => (string) ($info->purpose ?? ''),
                'needed_on'  => $this->formatDate($info->date_needed),
                'handled_by' => $this->handledBy($info),
            ]),
            'photography', 'video' => array_replace($row, [
                'requestor'  => $this->personName($requestor),
                'email'      => (string) ($requestor?->email ?? ''),
                'unit'       => (string) ($requestor?->department ?? ''),
                'details'    => (string) ($info->event ?? ''),
                'needed_on'  => $this->formatDate($info->date_needed),
                'handled_by' => $this->handledBy($info),
            ]),
            'layout', 'production', 'uzpost', 'uzpr' => array_replace($row, [
                'requestor'  => $this->personName($requestor),
                'email'      => (string) ($requestor?->email ?? ''),
                'unit'       => (string) ($requestor?->department ?? ''),
                'details'    => (string) ($info->purpose ?? ''),
                'needed_on'  => $this->formatDate($info->date_needed),
                'handled_by' => $this->handledBy($info),
            ]),
            'softcopy' => array_replace($row, [
                'requestor' => $this->personName($info, 'middle_name'),
                'email'     => (string) ($info->email ?? ''),
                'unit'      => (string) ($info->program ?: $info->school_level ?: ''),
                'details'   => trim(
                    ($info->year_level ? 'Year level: ' . $info->year_level : '')
                    . ($info->is_graduating ? ' · Graduating: ' . $info->is_graduating : ''),
                    ' ·'
                ),
                'needed_on' => $this->formatDate($info->date_photo),
            ]),
            'trademark' => array_replace($row, [
                'requestor' => $this->personName($info, 'middle_name', true),
                'email'     => (string) ($info->email ?? ''),
                'unit'      => (string) ($info->department_org ?? ''),
                'details'   => trim(
                    (string) ($info->trademark_to_use ?? '')
                    . ($info->purpose_of_use ? ' — ' . $info->purpose_of_use : ''),
                    ' —'
                ),
                'needed_on'  => $this->formatDate($info->date_to_use),
                'handled_by' => (string) ($info->approved_by ?: $info->produce ?: ''),
            ]),
            default => $row,
        };
    }

    /** Requestor rows keep the name split across columns; join it for display. */
    private function personName($info, string $middleColumn = 'middle', bool $withSalutation = false): string
    {
        if (! $info) {
            return '';
        }

        $first = (string) ($info->f_name ?? '');
        $middle = (string) ($info->{$middleColumn} ?? '');
        $last = (string) ($info->l_name ?? '');
        $name = trim(preg_replace('/\s+/', ' ', "{$first} {$middle} {$last}"));

        if ($withSalutation) {
            $name = trim(preg_replace('/\s+/', ' ', (string) ($info->salutation ?? '') . ' ' . $name));
        }

        return $name;
    }

    private function handledBy($info): string
    {
        $producer = $info->user?->fullname ?: $info->produce;

        return (string) ($producer ?? '');
    }

    private function formatDate($value): string
    {
        if (empty($value)) {
            return '';
        }

        try {
            return Carbon::parse($value)->format('M d, Y');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    }

    /* ---------------------------------------------------------------------
     | Labels
     | ------------------------------------------------------------------- */

    public function periodLabel(?int $month, ?int $year): string
    {
        $monthName = $month ? Carbon::create(2000, $month, 1)->format('F') : null;

        return match (true) {
            $monthName && $year => "{$monthName} {$year}",
            (bool) $monthName   => "{$monthName} (all years)",
            (bool) $year        => "All months {$year}",
            default             => 'All records',
        };
    }

    public function fileSuffix(?int $month, ?int $year): string
    {
        $monthName = $month ? Carbon::create(2000, $month, 1)->format('F') : null;

        return match (true) {
            $monthName && $year => "{$monthName}_{$year}",
            (bool) $monthName   => "{$monthName}_All-Years",
            (bool) $year        => (string) $year,
            default             => 'All',
        };
    }
}
