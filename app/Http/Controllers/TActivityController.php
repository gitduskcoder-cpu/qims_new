<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\TaskActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Exports\TActivitiesExport;
use Maatwebsite\Excel\Facades\Excel;

class TActivityController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $activity = TaskActivity::with('employee')->get();

        $employees = Employee::with(['mcompany', 'department', 'designation'])
            ->whereHas('mcompany', function ($q) {
                $q->where('name', 'LIKE', 'Quality%');
            })
            ->whereHas('designation', function ($q) {
                $q->where('name', 'LIKE', '%Manager%');
            })
            ->get();

        return view('tactivity.index', compact('employees', 'activity'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE TASK
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:employees,id',
            'related_to' => 'required|string|max:255',
            'description' => 'nullable|string',
            'input_field' => 'required|string',
            'weightage' => 'nullable|integer|min:1|max:500',
            'status' => 'required|in:active,inactive',
            'calculate' => 'nullable|in:calculate,not_calculate',
            'core' => 'nullable|in:core,not_core',
            'frequency' => 'nullable|in:Daily,Weekly,Monthly,As and when',
            'frequency_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        try {

            $task = TaskActivity::create([
                'user_id' => $request->user_id,
                'related_to' => $request->related_to,
                'description' => $request->description,
                'input_field' => $request->input_field,
                'weightage' => $request->calculate === 'not_calculate' ? $request->weightage ?? 100 : $request->weightage ?? 100,
                'status' => $request->status ?? 'active',
                'calculate' => $request->calculate,
                'core' => $request->core,
                'frequency' => $request->frequency,
                'frequency_date' => $request->frequency_date,
            ]);

            return response()->json([
                'status' => true,
                'success' => 'Task Activity has been successfully added!',
                'data' => $task
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Server error'
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT TASK
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $task = TaskActivity::with('employee')->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $task
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE TASK
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $task = TaskActivity::findOrFail($id);

        $request->validate([
            'user_id' => 'required|integer|exists:employees,id',
            'related_to' => 'required|string|max:255',
            'description' => 'required|string',
            'input_field' => 'required|string',
            'weightage' => 'nullable|integer|min:1|max:500',
            'status' => 'required|in:active,inactive',
            'calculate' => 'nullable|in:calculate,not_calculate',
            'core' => 'nullable|in:core,not_core',
            'frequency' => 'nullable|in:Daily,Weekly,Monthly,As and when',
            'frequency_date' => 'nullable|date',
        ]);

        try {

            $task->update([
                'user_id' => $request->user_id,
                'related_to' => $request->related_to,
                'description' => $request->description,
                'input_field' => $request->input_field,
                'weightage' => $request->calculate === 'not_calculate' ? $request->weightage ?? 100 : $request->weightage ?? 100,
                'status' => $request->status ?? 'active',
                'calculate' => $request->calculate,
                'core' => $request->core,
                'frequency' => $request->frequency,
                'frequency_date' => $request->frequency_date,
            ]);

            return response()->json([
                'success' => 'Task activity updated successfully!'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'error' => 'Update failed'
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT
    |--------------------------------------------------------------------------
    */
    public function exportExcel()
    {
        return Excel::download(new TActivitiesExport, 'taskactivities.xlsx');
    }
}