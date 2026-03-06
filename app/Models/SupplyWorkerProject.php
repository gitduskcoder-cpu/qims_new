<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Client;
use App\Models\Employee;

class SupplyWorkerProject extends Model
{
    use HasFactory;

    protected $table = 'supply_worker_projects';

    protected $fillable = [
        'project_code',
        'project_name',
        'client_id',
        'representative_id',
        'status',
        'start_date',
        'end_date'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function representative()
    {
        return $this->belongsTo(Employee::class, 'representative_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Members Mapping (Many-to-Many)
    |--------------------------------------------------------------------------
    */

    public function members()
    {
        return $this->belongsToMany(
            Employee::class,
            'supply_worker_project_members',
            'project_id',
            'employee_id'
        )
        ->withPivot([
            'role',
            'start_date',
            'end_date',
            'normal_hour_cost',
            'ot_hour_cost'
        ])
        ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Role-Based Filters
    |--------------------------------------------------------------------------
    */

    public function workers()
    {
        return $this->members()->wherePivot('role', 'Employee');
    }

    public function supervisors()
    {
        return $this->members()->wherePivot('role', 'Supervisor');
    }

    public function managers()
    {
        return $this->members()->wherePivot('role', 'SManager');
    }
}