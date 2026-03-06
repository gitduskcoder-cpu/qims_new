<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;

    protected $fillable = [
        'finance_group_id',
        'finance_category_id',
        'mcompany_id',
        'representative_id',
        'worker_id',
        'bank_account_id',
        'income_name',
        'income_date',
        'for_month',
        'qty',
        'price',
        'amount',
        'discount',
        'gst_type',
        'gst_amount',
        'total_amount',
        'bankin_date',
        'bankin_month',
        'ageing_days',
        'remarks',
    ];

    protected $casts = [
        'income_date' => 'date',
        'for_month' => 'date',
        'bankin_date' => 'date',
        'bankin_month' => 'date',
        'qty' => 'decimal:2',
        'price' => 'decimal:2',
        'amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'gst_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'representative_id' => 'integer',
        'worker_id' => 'integer',
    ];

    // Relationships
    public function group()
    {
        return $this->belongsTo(FinanceGroup::class, 'finance_group_id');
    }

    public function category()
    {
        return $this->belongsTo(FinanceCategory::class, 'finance_category_id');
    }

    public function company()
    {
        return $this->belongsTo(Mcompany::class, 'mcompany_id');
    }

    public function bank()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function representative()
    {
        return $this->belongsTo(Employee::class, 'representative_id');
    }

    public function worker()
    {
        return $this->belongsTo(Employee::class, 'worker_id');
    }
}
