<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\MCompany;
use App\Models\Department;
use App\Models\Shift;
use App\Models\SupplyWorkerProject;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /* =========================
       INDEX
    ==========================*/
        public function index()
        {
            return view('attendance.index', [
                'companies'   => MCompany::all(),
                'departments' => Department::all(),
                'shifts'      => Shift::where('status','Active')->orderBy('shift_name')->get(),
                'projects'    => SupplyWorkerProject::where('status','Active')->get()
            ]);
        }

    /* =========================
       LOAD EMPLOYEES
    ==========================*/
    public function getEmployees(Request $request)
    {
        $request->validate([
            'company_id'      => 'required',
            'shift_id'        => 'required',
            'attendance_date' => 'required|date|before_or_equal:today',
        ]);

        $employeeIds = DB::table('shift_allocations')
            ->where('shift_id', $request->shift_id)
            ->whereDate('date', $request->attendance_date)
            ->pluck('employee_id');

        if ($employeeIds->isEmpty()) {
            return response()->json([]);
        }

        $employees = Employee::whereIn('id', $employeeIds)
            ->where('company_id', $request->company_id)
            ->when($request->department_id, fn ($q) =>
                $q->where('department_id', $request->department_id)
            )
            ->get();

        $attendanceMap = Attendance::where('attendance_date', $request->attendance_date)
            ->where('company_id', $request->company_id)
            ->get()
            ->keyBy('employee_id');

        $shift = Shift::find($request->shift_id);

        return response()->json(
            $employees->map(function ($emp) use ($attendanceMap, $shift) {
                $att = $attendanceMap->get($emp->id);

                return [
                    'id'        => $emp->id,
                    'name'      => $emp->first_name . ' ' . $emp->last_name,
                    'status'    => $att->status ?? 'present',
                    'check_in'  => in_array($att->status ?? '', ['absent','pna','leave'])
                                    ? ''
                                    : ($att?->check_in?->format('H:i') ?? $shift->in_time),
                    'check_out' => in_array($att->status ?? '', ['absent','pna','leave'])
                                    ? ''
                                    : ($att?->check_out?->format('H:i') ?? $shift->out_time),
                    'is_locked' => (bool) $att,
                ];
            })
        );
    }

    /* =========================
       BULK SAVE
    ==========================*/
   public function saveAttendance(Request $request)
{
    $request->validate([
        'attendance_date' => 'required|date|before_or_equal:today',
        'company_id'      => 'required|exists:mcompanies,id',
        'department_id'   => 'nullable|exists:departments,id',
        'shift_id'        => 'required|exists:shifts,id',
        'employee_ids'    => 'required|array',
        'status'          => 'required|array',
        'check_in'        => 'nullable|array',
        'check_out'       => 'nullable|array',
        'project_id'      => 'nullable|array',
        'no_break'        => 'nullable|array',
    ]);

    foreach ($request->employee_ids as $empId)
    {
        $status = $request->status[$empId] ?? 'Present';

        $noTimeStatuses = ['Absent','PNA','Leave'];

        $checkIn = in_array($status,$noTimeStatuses)
            ? null
            : ($request->check_in[$empId] ?? null);

        $checkOut = in_array($status,$noTimeStatuses)
            ? null
            : ($request->check_out[$empId] ?? null);

        $projectId = $request->project_id[$empId] ?? null;

        $noBreak = isset($request->no_break[$empId]) ? 1 : 0;
            
        /*
        ⭐ FINAL PAYROLL ATTENDANCE ENGINE
        */

            $normalHours = 0;
            $otHours = 0;
            $breakHours = $noBreak ? 0 : 1;

            if(!empty($checkIn) && !empty($checkOut))
            {
                $date = $request->attendance_date;

                $in  = Carbon::parse($date.' '.$checkIn);
                $out = Carbon::parse($date.' '.$checkOut);

                if($out->greaterThan($in))
                {
                    $workHours = $in->diffInMinutes($out)/ 60;

                    // $workHours = $workMinutes / 60;

                    $netHours = $workHours - $breakHours;

                    if($netHours < 0){
                        $netHours = 0;
                    }

                    $normalHours = min(8,$netHours);
                    $otHours = max(0,$netHours - 8);
                }
            }
            // print_r($normalHours);
            // print_r($otHours);
            // print_r($breakHours);die;
        /*
        ⭐ SAVE DATABASE
        */
        Attendance::updateOrCreate(
            [
                'employee_id'     => $empId,
                'attendance_date' => $request->attendance_date,
                'project_id'      => $projectId
            ],

            [
                'company_id'    => $request->company_id,
                'department_id' => $request->department_id,
                'shift_id'       => $request->shift_id,

                'status'        => $status,
                'check_in'      => $checkIn,
                'check_out'     => $checkOut,

                'normal_hours'=>round($normalHours,2),
                'ot_hours'=>round($otHours,2),
                'break_hours'=>$breakHours,
                
                'no_break'=>$noBreak,

                'is_manual'     => true,
                'updated_by'    => Auth::id()
            ]
        );
    }

    return back()->with('success','Attendance saved successfully');
}

    /* =========================
       UPDATE SINGLE ROW
    ==========================*/
    public function updateAttendance(Request $request)
    {
        $request->validate([
            'employee_id'     => 'required|exists:employees,id',
            'attendance_date' => 'required|date|before_or_equal:today',
            'status'          => 'required|string',
            'check_in'        => 'nullable|string',
            'check_out'       => 'nullable|string',
        ]);

        $noTimeStatuses = ['absent', 'pna', 'leave'];

        Attendance::updateOrCreate(
            [
                'employee_id'     => $request->employee_id,
                'attendance_date' => $request->attendance_date,
            ],
            [
                'status'     => $request->status,
                'check_in'   => in_array($request->status, $noTimeStatuses) ? null : $request->check_in,
                'check_out'  => in_array($request->status, $noTimeStatuses) ? null : $request->check_out,
                'updated_by' => Auth::id(),
            ]
        );

        return response()->json(['success' => true]);
    }

    /* =========================
       DELETE
    ==========================*/
    public function deleteAttendance(Request $request)
    {
        $request->validate([
            'employee_id'     => 'required|exists:employees,id',
            'attendance_date' => 'required|date',
        ]);

        Attendance::where([
            'employee_id'     => $request->employee_id,
            'attendance_date' => $request->attendance_date,
        ])->delete();

        return response()->json(['success' => true]);
    }
}
