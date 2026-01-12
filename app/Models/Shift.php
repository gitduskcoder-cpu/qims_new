<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $table = 'shifts';

    protected $fillable = [
        'shift_name',
        'total_hours',
        'mandatory_hours',
        'in_time',
        'out_time',
        'normal_hours',
        'ot_hours',
        'break_hours',
    ];

    /**
     * Cast attributes to correct types
     */
    protected $casts = [
        'in_time' => 'datetime:H:i',
        'out_time' => 'datetime:H:i',
        'total_hours' => 'integer',
        'mandatory_hours' => 'integer',
        'normal_hours' => 'integer',
        'ot_hours' => 'integer',
        'break_hours' => 'integer',
    ];
}
