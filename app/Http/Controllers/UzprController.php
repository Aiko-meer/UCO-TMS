<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUzprRequest;
use App\Models\Departments;
use App\Models\Publishing_request_informaitons;
use App\Models\Requestor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Events\SocmedRequestUpdated;
use App\Support\SafeBroadcast;

/**
 * UZ PR dashboard.
 *
 * This used to query App\Models\Publishing_requests, which does not exist, so
 * the page threw "Class not found" and every notification pointing at a UZ PR
 * request landed on a 500. Publishing requests are Requestor rows whose child
 * row has specification 'uzpr'.
 */
class UzprController extends Controller
{
    private const SPECIFICATION = 'uzpr';

    public function dashboard()
    {
        $departments = Departments::orderBy('code')->get();

        $base = fn () => Requestor::with('publishing.user')
            ->whereHas('publishing', function ($query) {
                $query->where('specification', self::SPECIFICATION);
            });

        $requests = $base()->orderBy('id', 'desc')->get();

        $users = User::whereIn('user_type', ['creative_team', 'creative_admin'])
            ->withCount([
                'layoutRequests as in_progress_count' => function ($query) {
                    $query->where('status', 2)->where('specification', self::SPECIFICATION);
                },
                'layoutRequests as in_pending_count' => function ($query) {
                    $query->where('status', 0)->where('specification', self::SPECIFICATION);
                },
                'layoutRequests as approved_count' => function ($query) {
                    $query->where('status', 1)->where('specification', self::SPECIFICATION);
                },
                'layoutRequests as total_count' => function ($query) {
                    $query->where('specification', self::SPECIFICATION);
                },
            ])
            ->get();

        // Finished requests: approved (1) or sent for client approval (4).
        // Month/year are optional because the archive table filters client-side.
        $year = request('year');
        $month = request('month');

        $archived = $base()
            ->whereHas('publishing', function ($query) use ($year, $month) {
                $query->whereIn('status', [1, 4])
                    ->when($year, fn ($q) => $q->whereYear('created_at', $year))
                    ->when($month, fn ($q) => $q->whereMonth('created_at', $month));
            })
            ->get();

        $totalRequests = $base()->count();

        $inProgressCount = $base()->whereHas('publishing', fn ($q) => $q->where('status', 2))->count();
        $pendingCount = $base()->whereHas('publishing', fn ($q) => $q->where('status', 0))->count();
        $approvalCount = $base()->whereHas('publishing', fn ($q) => $q->where('status', 1))->count();

        $monthCount = $base()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $totalCount = $totalRequests;

        $inProgressPercentage = $totalRequests > 0 ? round(($inProgressCount / $totalRequests) * 100) : 0;
        $pendingPercentage = $totalRequests > 0 ? round(($pendingCount / $totalRequests) * 100) : 0;
        $approvalPercentage = $totalRequests > 0 ? round(($approvalCount / $totalRequests) * 100) : 0;

        return view('admin.Creatives.uzpr.index', compact(
            'departments',
            'requests',
            'users',
            'archived',
            'totalRequests',
            'inProgressCount',
            'pendingCount',
            'approvalCount',
            'inProgressPercentage',
            'pendingPercentage',
            'approvalPercentage',
            'monthCount',
            'totalCount',
        ));
    }

    public function store(StoreUzprRequest $request)
    {
        $validatedData = $request->validated();

        DB::beginTransaction();

        try {
            do {
                $randomRequestId = Str::random(6);
            } while (Requestor::where('request_id', $randomRequestId)->exists());

            $name = trim($validatedData['full_name']);
            $parts = preg_split('/\s+/', $name, 2);

            Requestor::create([
                'request_id' => $randomRequestId,
                'email' => $validatedData['email'],
                'f_name' => $parts[0] ?? $name,
                'l_name' => $parts[1] ?? '',
                'department' => $validatedData['department'],
            ]);

            Publishing_request_informaitons::create([
                'request_id' => $randomRequestId,
                'purpose' => $validatedData['purpose'],
                'date_needed' => $validatedData['date_needed'],
                'specification' => self::SPECIFICATION,
                'section' => $validatedData['section'],
                'approve' => $validatedData['approve'],
                'status' => '0',
                'date_event' => $validatedData['date_event'],
                'content_information' => $validatedData['content_information'],
                'reference' => $validatedData['content_attachment'] ?? null,
                'sdg' => $validatedData['sdg'] ?? null,
            ]);

            DB::commit();

            SafeBroadcast::dispatch(SocmedRequestUpdated::class);

            return redirect()->back()->with('success', 'Request saved successfully!');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Failed to save: '.$e->getMessage());
        }
    }

    public function update(Request $request, $request_id)
    {
        DB::beginTransaction();

        try {
            $req = Publishing_request_informaitons::where('request_id', $request_id)->firstOrFail();
            $this->authorizeTaskUpdate($request, $req);

            $req->update([
                'status' => $request->input('status'),
                'produce' => $request->input('produce'),
            ]);

            DB::commit();

            SafeBroadcast::dispatch(SocmedRequestUpdated::class);

            return redirect()->back()->with('success', 'Request updated successfully!');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            DB::rollBack();

            throw $e; // a 403 must stay a 403, not become an error message
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Failed to update: '.$e->getMessage());
        }
    }

    public function taketask(Request $request, $request_id)
    {
        $employeeId = auth()->user()->employee_id;
        abort_if(empty($employeeId), 403, 'Your account has no employee ID.');

        $req = Publishing_request_informaitons::where('request_id', $request_id)->firstOrFail();
        \Illuminate\Support\Facades\Gate::authorize('take', $req);

        $req->update([
            'status'  => 2, // In Progress
            'produce' => $employeeId,
        ]);

        SafeBroadcast::dispatch(SocmedRequestUpdated::class);

        return redirect()->back()->with('success', 'You took this task!');
    }

    public function assignTask(Request $request, $request_id)
    {
        $data = $request->validate([
            'user_assigned' => ['required', 'string'],
        ]);

        $req = Publishing_request_informaitons::where('request_id', $request_id)->firstOrFail();
        \Illuminate\Support\Facades\Gate::authorize('supervise', $req);

        $req->update([
            'status'  => 2, // In Progress
            'produce' => $data['user_assigned'],
        ]);

        SafeBroadcast::dispatch(SocmedRequestUpdated::class);

        return redirect()->back()->with('success', 'Request assigned successfully!');
    }

    /**
     * Team member sent the finished output to the requester: "For Approval".
     */
    public function markAsSent(Request $request, $request_id)
    {
        $req = Publishing_request_informaitons::where('request_id', $request_id)->firstOrFail();

        // Supervisors, or the team member the task is assigned to.
        \Illuminate\Support\Facades\Gate::authorize('work', $req);

        $req->status = 4; // For Approval
        $req->save();

        SafeBroadcast::dispatch(SocmedRequestUpdated::class);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
        ]);
    }

    /**
     * The requester approved the output: "Done".
     */
    public function markasDone(Request $request, $request_id)
    {
        $req = Publishing_request_informaitons::where('request_id', $request_id)->firstOrFail();
        \Illuminate\Support\Facades\Gate::authorize('work', $req);

        $req->status = 1; // Done / Approved
        $req->date_approved = now();
        $req->save();

        SafeBroadcast::dispatch(SocmedRequestUpdated::class);

        return redirect()->back()->with('success', 'Request marked as done!');
    }

    /**
     * Supervisors only: reject the request.
     */
    public function markAsDenied(Request $request, $request_id)
    {
        $req = Publishing_request_informaitons::where('request_id', $request_id)->firstOrFail();
        \Illuminate\Support\Facades\Gate::authorize('supervise', $req);

        $req->status = 3; // Denied
        $req->date_approved = null;
        $req->save();

        SafeBroadcast::dispatch(SocmedRequestUpdated::class);

        return response()->json(['success' => true]);
    }
}
