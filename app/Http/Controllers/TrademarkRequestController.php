<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTrademarkRequest;use App\Models\TrademarkRequest;
use App\Models\Soft_copy_requests;
use App\Models\Publishing_requests;
use App\Models\Photo_vid_requests;
use App\Models\Socmed_request;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class TrademarkRequestController extends Controller
{
    //
    function dashboard()
    {

        $softCopies = TrademarkRequest::latest()->get();
        $departments = \App\Models\Departments::orderBy('code')->get();
    return view('admin.trademark.index', compact(
            'softCopies',
            'departments',
             ));
    }

    public function store(StoreTrademarkRequest $request)
    {
    // 1. Generate a unique 6-character random request ID first
        do {
            $randomRequestId = Str::random(6);
        } while (TrademarkRequest::where('request_id', $randomRequestId)->exists());    
    // 2. Validate incoming form inputs
        $validated = $request->validated();

        // 3. Default status (0 = Pending)
        $validated['status'] = 0;
        $validated['request_id'] = $randomRequestId;

        // 4. Create and save record to the database
        TrademarkRequest::create($validated);

        // 5. Return the saved reference to the requestor
        if ($request->wantsJson()) {
            return response()->json([
                'ref' => $randomRequestId,
                'message' => 'Trademark request submitted successfully!',
            ], 201);
        }

        return redirect()->back()->with('success', 'Trademark request submitted successfully!');
    }

     public function markAsSent(Request $request, $id)
        {
            $softCopy = TrademarkRequest::findOrFail($id);
            $softCopy->status = 1; // Approved / Sent
            $softCopy->save();

            return response()->json(['success' => true]);
        }

    public function markAsDenied(Request $request, $id)
        {
            $softCopy = TrademarkRequest::findOrFail($id);
            $softCopy->status = 2; // 2 = Rejected / Denied
            $softCopy->save();

            return response()->json(['success' => true]);
        }
}
