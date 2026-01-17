<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShiftAllocation;
use App\Models\Employee;
use App\Models\Shift;
use DB;

class ShiftAllocationController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        $shifts = Shift::all();

        $allocations = ShiftAllocation::with(['employee', 'shift'])
            ->where('status', 'active')
            ->get();

        return view('shift_allocation.index', compact('employees', 'shifts', 'allocations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'shift_id' => 'required|exists:shifts,id',
            'effective_date' => 'required|date',
        ]);

        $allocation = DB::transaction(function () use ($request) {

            ShiftAllocation::where('employee_id', $request->employee_id)
                ->where('status', 'active')
                ->update(['status' => 'inactive']);

            return ShiftAllocation::create([
                'employee_id' => $request->employee_id,
                'shift_id' => $request->shift_id,
                'status' => 'active',
                'effective_date' => $request->effective_date,
            ]);
        });

        // Load relations
        $allocation->load('employee', 'shift');

        return response()->json([
            'id' => $allocation->id,
            'employee_name' => optional($allocation->employee)->first_name . ' ' . optional($allocation->employee)->last_name,
            'shift_name' => optional($allocation->shift)->shift_name,
            'effective_date' => $allocation->effective_date->format('Y-m-d'),
            'message' => 'Shift allocated successfully'
        ]);
    }


    public function edit($id)
    {
        $allocation = ShiftAllocation::with('employee','shift')->findOrFail($id);

        return response()->json([
            'id' => $allocation->id,
            'shift_id' => $allocation->shift_id,
            'employee_name' => optional($allocation->employee)->first_name . ' ' . optional($allocation->employee)->last_name,
            'shift_name' => optional($allocation->shift)->shift_name,
            // Format for HTML date input
            'effective_date' => $allocation->effective_date ? $allocation->effective_date->format('Y-m-d') : null,
        ]);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'effective_date' => 'required|date',
        ]);

        // Use transaction to ensure atomicity
        $newAllocation = DB::transaction(function () use ($request, $id) {

            $allocation = ShiftAllocation::findOrFail($id);

            // Mark old allocations inactive
            ShiftAllocation::where('employee_id', $allocation->employee_id)
                ->where('status', 'active')
                ->update(['status' => 'inactive']);

            // Create new allocation
            return ShiftAllocation::create([
                'employee_id' => $allocation->employee_id,
                'shift_id' => $request->shift_id,
                'status' => 'active',
                'effective_date' => $request->effective_date,
            ]);
        });

        // Load relations
        $newAllocation->load('employee', 'shift');

        // Format effective_date as dd-mm-yyyy
        $formattedDate = $newAllocation->effective_date 
            ? \Carbon\Carbon::parse($newAllocation->effective_date)->format('d-m-Y')
            : null;

        return response()->json([
            'id' => $newAllocation->id,
            'employee_name' => optional($newAllocation->employee)->first_name . ' ' . optional($newAllocation->employee)->last_name,
            'shift_name' => optional($newAllocation->shift)->shift_name,
            'effective_date' => $formattedDate,
            'message' => 'Shift updated successfully'
        ]);
    }


}
