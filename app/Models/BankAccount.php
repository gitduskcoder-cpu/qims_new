<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $fillable = [
        'bank_name',
        'account_name',
        'account_number',
        'account_type',
        'branch',
        'ifsc_code',
        'opening_balance',
        'status'
    ];
}
