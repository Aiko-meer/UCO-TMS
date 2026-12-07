<?php

namespace App\Http\Controllers;

use App\Models\Departments;
use App\Models\Requestor;
use App\Models\TrademarkRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    /**
     * List every department plus how many requests already use its code.
     */
    public function index()
    {
        $departments = Departments::orderBy('code')->get();

        $requestorUsage = Requestor::query()
            ->selectRaw('department, COUNT(*) as total')
            ->whereNotNull('department')
            ->groupBy('department')
            ->pluck('total', 'department');

        $trademarkUsage = TrademarkRequest::query()
            ->selectRaw('department_org, COUNT(*) as total')
            ->whereNotNull('department_org')
            ->groupBy('department_org')
            ->pluck('total', 'department_org');

        $departments->each(function ($department) use ($requestorUsage, $trademarkUsage) {
            $department->usage_count = (int) ($requestorUsage[$department->code] ?? 0)
                + (int) ($trademarkUsage[$department->code] ?? 0);
        });

        return view('admin.departments.index', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'code' => $this->normalizeCode($request->input('code')),
            'name' => trim((string) $request->input('name')),
        ]);

        $validated = $request->validate($this->rules(), $this->messages());

        Departments::create($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department "' . $validated['code'] . '" was added.');
    }

    public function update(Request $request, Departments $department)
    {
        $request->merge([
            'code' => $this->normalizeCode($request->input('code')),
            'name' => trim((string) $request->input('name')),
        ]);

        $validated = $request->validate(
            $this->rules($department),
            $this->messages()
        );

        $oldCode = $department->code;

        $moved = DB::transaction(function () use ($department, $validated, $oldCode) {
            $department->update($validated);

            if ($oldCode === $department->code) {
                return 0;
            }

            // Keep history consistent when a code is corrected: every request
            // that used the old code follows the department to its new code.
            $moved = Requestor::where('department', $oldCode)
                ->update(['department' => $department->code]);

            $moved += TrademarkRequest::where('department_org', $oldCode)
                ->update(['department_org' => $department->code]);

            return $moved;
        });

        $renamed = $oldCode !== $department->code;

        return redirect()
            ->route('departments.index')
            ->with('success', $renamed
                ? 'Department updated to "' . $department->code . '". '
                    . ($moved > 0
                        ? $moved . ' existing request' . ($moved === 1 ? '' : 's') . ' moved to the new code.'
                        : 'No existing requests needed updating.')
                : 'Department "' . $department->code . '" was updated.');
    }

    public function destroy(Departments $department)
    {
        $usage = Requestor::where('department', $department->code)->count()
            + TrademarkRequest::where('department_org', $department->code)->count();

        if ($usage > 0) {
            return redirect()
                ->route('departments.index')
                ->with('error', 'Cannot delete "' . $department->code . '": it is still used by '
                    . $usage . ' request' . ($usage === 1 ? '' : 's') . '. Rename it instead.');
        }

        if (Departments::count() <= 1) {
            return redirect()
                ->route('departments.index')
                ->with('error', 'At least one department must remain so the request forms stay usable.');
        }

        $code = $department->code;
        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department "' . $code . '" was deleted.');
    }

    /**
     * Department codes are always stored uppercase so the codes used by the
     * public forms and the admin forms match exactly.
     */
    private function normalizeCode(?string $code): string
    {
        return strtoupper(preg_replace('/\s+/', ' ', trim((string) $code)));
    }

    private function rules(?Departments $ignore = null): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Z0-9][A-Z0-9 .&_\/-]*$/',
                Rule::unique('departments', 'code')->ignore($ignore?->id),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departments', 'name')->ignore($ignore?->id),
            ],
        ];
    }

    private function messages(): array
    {
        return [
            'code.required' => 'The department code is required.',
            'code.unique'   => 'That department code already exists.',
            'code.regex'    => 'Use letters, numbers, spaces, and . & _ / - only (e.g. UCO or F45-CS).',
            'name.required' => 'The department name is required.',
            'name.unique'   => 'That department name already exists.',
        ];
    }
}
