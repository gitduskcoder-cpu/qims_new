<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerActivity extends Model
{
    protected $table = 'manager_activities';

    protected $fillable = [
        'task_id',
        'user_id',
        'activity_date',
        'status',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];
}
