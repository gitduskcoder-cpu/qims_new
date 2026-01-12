<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
    ];

    /**
     * A project can have many sub-projects
     */
    public function subProjects()
    {
        return $this->hasMany(SubProject::class, 'project_id');
    }
}
