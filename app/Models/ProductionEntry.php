<?php

// app/Models/ProductionEntry.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionEntry extends Model
{
    protected $fillable = [
        'production_date',
        'employee_id',
        'project_id',
        'project_sub_code_id',
        'production_hours',
        'remarks'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function subCode()
    {
        return $this->belongsTo(SubProject::class, 'project_sub_code_id');
    }
}
