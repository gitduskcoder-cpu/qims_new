<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\ShiftAllocation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ?? Carbon::today()->toDateString();

        $attendances = Attendance::with('employee')
            ->where('date', $date)
            ->orderBy('employee_id')
            ->get();

        // Attach shift allocation dynamically
        $attendances->map(function ($attendance) use ($date) {

            $shiftAllocation = ShiftAllocation::with('shift')
                ->where('employee_id', $attendance->employee_id)
                ->where('effective_date', '<=', $date)
                ->where('status', 'active')
                ->orderBy('effective_date', 'desc')
                ->first();

            $attendance->shiftAllocation = $shiftAllocation;
            return $attendance;
        });

        return view('attendance.index', compact('attendances', 'date'));
    }

    public function updateStatus(Request $request, $attendance)
    {
        $request->validate([
            'status' => 'required|in:present,absent'
        ]);

        $attendance = Attendance::findOrFail($attendance);

        $attendance->update([
            'status'      => $request->status,
            'updated_by'  => auth()->id(),
        ]);

        return response()->json([
            'message' => 'Attendance status updated successfully'
        ]);
    }
}
