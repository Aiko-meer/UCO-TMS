<?php

namespace App\Http\Controllers;

use App\Models\RequestLog;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Staff view of a request's full history (who did what, and when). */
class RequestHistoryController extends Controller
{
    public function show(Request $request, string $requestId, ReportService $reports): JsonResponse
    {
        // Same role-to-form mapping the reports use, so staff only see history of forms they work on
        $forms = array_keys($reports->formsFor($request->user()->user_type));
        abort_if(empty($forms), 403, 'You do not have access to request history.');

        $allowed = $forms;
        if (in_array('layout', $forms, true)) {
            $allowed[] = 'creative';
            $allowed[] = 'publication';
        }

        $logs = RequestLog::with('actor:id,fullname')
            ->where('request_id', $requestId)
            ->whereIn('form', $allowed)
            ->orderBy('created_at')->orderBy('id')
            ->get();

        return response()->json([
            'request_id' => $requestId,
            'history' => $logs->map(fn (RequestLog $log) => [
                'when' => $log->created_at?->format('M j, Y g:i A'),
                'text' => $log->describe().($log->assigned_to ? ' ('.$log->assigned_to.')' : ''),
                'by'   => $log->actor?->fullname ?? ($log->event === 'submitted' ? 'Requester' : 'System'),
            ])->values(),
        ]);
    }
}
