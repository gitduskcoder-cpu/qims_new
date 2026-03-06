<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceGroup extends Model
{
    protected $fillable = ['name', 'type', 'status'];

    public function categories()
    {
        return $this->hasMany(FinanceCategory::class, 'finance_group_id');
    }
}