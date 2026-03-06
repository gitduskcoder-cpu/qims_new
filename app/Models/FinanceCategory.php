<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceCategory extends Model
{
    protected $fillable = ['finance_group_id', 'name', 'type', 'status'];

    public function group()
    {
        return $this->belongsTo(FinanceGroup::class, 'finance_group_id');
    }
}