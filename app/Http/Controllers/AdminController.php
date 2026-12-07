<?php

namespace App\Http\Controllers;

use App\Models\Photo_vid_request_informations;
use App\Models\Publishing_request_informaitons;
use App\Models\Requestor;
use App\Models\Socmed_request_information;
use App\Models\Soft_copy_requests;
use App\Models\TrademarkRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $currentYear = (int) now()->year;
        $year = (int) $request->query('year', $currentYear);

        if ($year < 2000 || $year > 2100) {
            $year = $currentYear;
        }

        // Always offer the current year plus the five before it, and reach
        // further back if older requests exist or an older year was chosen.
        $earliestYear = min(
            $this->earliestRequestYear($currentYear),
            $currentYear - 5,
            $year
        );

        $availableYears = range($currentYear, $earliestYear);

        [$requestTypeSummary, $requestStatusSummary, $requestGrandTotal] = $this->requestOverview($year);

        return view('admin.index', compact(
            'requestTypeSummary',
            'requestStatusSummary',
            'requestGrandTotal',
            'year',
            'availableYears'
        ));
    }

    /**
     * Earliest year with at least one request. The picker extends back to it
     * when the office has data older than its default five-year window.
     */
    private function earliestRequestYear(int $currentYear): int
    {
        $models = [
            Socmed_request_information::class,
            Photo_vid_request_informations::class,
            Publishing_request_informaitons::class,
            Soft_copy_requests::class,
            TrademarkRequest::class,
        ];

        $earliest = null;

        foreach ($models as $model) {
            $firstRequest = $model::min('created_at');

            if ($firstRequest) {
                $firstYear = (int) Carbon::parse($firstRequest)->year;
                $earliest = $earliest === null ? $firstYear : min($earliest, $firstYear);
            }
        }

        return $earliest === null ? $currentYear : min($earliest, $currentYear);
    }

    /**
     * Normalize the status codes used by the different request workflows.
     * Publication status 4 is "For Approval" and status 1 is approved.
     */
    private function requestOverview(int $year): array
    {
        $summary = collect([
            'socmed' => $this->summarizeStatuses(
                Socmed_request_information::query()->whereYear('created_at', $year),
                [0 => 'pending', 1 => 'in_progress', 2 => 'completed', 3 => 'rejected']
            ),
            'photo' => $this->summarizeStatuses(
                Photo_vid_request_informations::query()->whereYear('created_at', $year),
                [0 => 'pending', 1 => 'in_progress', 2 => 'completed', 3 => 'rejected']
            ),
            'softcopy' => $this->summarizeStatuses(
                Soft_copy_requests::query()->whereYear('created_at', $year),
                [0 => 'pending', 1 => 'completed', 2 => 'rejected']
            ),
            'trademark' => $this->summarizeStatuses(
                TrademarkRequest::query()->whereYear('created_at', $year),
                [0 => 'pending', 1 => 'completed', 2 => 'rejected']
            ),
        ]);

        foreach (['layout', 'production', 'uzpr', 'uzpost'] as $specification) {
            $summary->put($specification, $this->summarizeStatuses(
                Publishing_request_informaitons::query()
                    ->where('specification', $specification)
                    ->whereYear('created_at', $year),
                [0 => 'pending', 2 => 'in_progress', 4 => 'for_approval', 3 => 'rejected', 1 => 'completed']
            ));
        }

        $statusKeys = ['pending', 'in_progress', 'for_approval', 'rejected', 'completed'];
        $statusTotals = array_fill_keys($statusKeys, 0);
        $grandTotal = 0;

        foreach ($summary as $counts) {
            foreach ($statusKeys as $status) {
                $statusTotals[$status] += $counts[$status];
            }
            $grandTotal += $counts['total'];
        }

        return [$summary->all(), $statusTotals, $grandTotal];
    }

    /**
     * Fetch one row of status counts per request type instead of loading every record.
     */
    private function summarizeStatuses(Builder $query, array $statusMap): array
    {
        $counts = array_fill_keys(['pending', 'in_progress', 'for_approval', 'rejected', 'completed', 'total'], 0);
        $grouped = $query->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $counts['total'] = (int) $grouped->sum();

        foreach ($grouped as $status => $total) {
            $normalizedStatus = is_numeric($status) ? (int) $status : $status;
            if (isset($statusMap[$normalizedStatus])) {
                $counts[$statusMap[$normalizedStatus]] += (int) $total;
            }
        }

        return $counts;
    }
}
