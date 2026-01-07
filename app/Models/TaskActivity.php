<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskActivity extends Model
{
    protected $table = 'task_activities';

    protected $fillable = [
        'user_id',
        'related_to',
        'description',
        'input_field',
    ];

   
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'user_id', 'id');
    }
    
}
