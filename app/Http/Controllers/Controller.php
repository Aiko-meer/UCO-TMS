<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

abstract class Controller
{
    /**
     * Shared check for the "update request" forms (see RequestTaskPolicy):
     * you must be allowed to work on this request, and only a supervisor may
     * change who it is assigned to.
     */
    protected function authorizeTaskUpdate(Request $request, Model $req): void
    {
        Gate::authorize('work', $req);

        if ($request->has('produce') && (string) ($request->input('produce') ?: '') !== (string) ($req->produce ?? '')) {
            Gate::authorize('supervise', $req);
        }
    }
}
