<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'company_id',
        'department_id',
        'shift_id',
        'shift_allocation_id',

        'project_id',
        'attendance_date',
        'status',

        'check_in',
        'check_out',

        'normal_hours',
        'ot_hours',
        'break_hours',

        'no_break',

        'late_minutes',
        'early_out_minutes',

        'is_manual',
        'remarks',

        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'attendance_date'    => 'date',

        'check_in'           => 'datetime:H:i',
        'check_out'          => 'datetime:H:i',

        'normal_hours'       => 'float',
        'ot_hours'           => 'float',
        'break_hours'        => 'float',

        'late_minutes'       => 'integer',
        'early_out_minutes'  => 'integer',
        
        'no_break'           => 'boolean', 
        'is_manual'          => 'boolean',
    ];

    // Status constants
    public const STATUS_PRESENT = 'Present';
    public const STATUS_ABSENT  = 'Absent';
    public const STATUS_LEAVE   = 'Leave';
    public const STATUS_PNA     = 'PNA';
    public const STATUS_HOLIDAY = 'Holiday';

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function shiftAllocation()
    {
        return $this->belongsTo(ShiftAllocation::class);
    }

    public function company()
    {
        return $this->belongsTo(MCompany::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

     public function project()
    {
        return $this->belongsTo(SupplyWorkerProject::class,'project_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
