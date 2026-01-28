<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Project extends Model
{
    use HasFactory;

    protected $table = 'projects';

    protected $fillable = [
        'project_code',
        'name',
        'description',
        'start_date',
        'end_date',
        'client_id',
        'yard',
        'work_order_no',
        'work_order_date',
        'representative_id',
    ];

    /*
    |-------------------------------------------------
    | Date Casting
    |-------------------------------------------------
    */
    protected $casts = [
        'start_date'       => 'date',
        'end_date'         => 'date',
        'work_order_date'  => 'date',
    ];

    /*
    |-------------------------------------------------
    | Relationships
    |-------------------------------------------------
    */

    /**
     * Project belongs to a Client
     */
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    /**
     * Project representative (Employee – Manager)
     */
    public function representative()
    {
        return $this->belongsTo(Employee::class, 'representative_id');
    }

    /**
     * A project can have many sub-projects
     */
    public function subProjects()
    {
        return $this->hasMany(SubProject::class, 'project_id');
    }
    public function yard()
    {
        return $this->belongsTo(Yard::class);
    }

}
