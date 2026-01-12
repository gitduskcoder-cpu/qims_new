<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ShiftAllocation extends Model
{
    protected $table = 'shift_allocations';

    protected $fillable = [
        'employee_id',
        'shift_id',
        'status',
        'effective_date',
    ];

    protected $casts = [
        'effective_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    // Get active shift allocation
    public function scopeActive(Builder $query)
    {
        return $query->where('status', 'active');
    }

    // Get allocations effective on or before a date
    public function scopeEffectiveOn(Builder $query, $date)
    {
        return $query->where('effective_date', '<=', $date);
    }
}
