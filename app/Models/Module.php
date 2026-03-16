<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','slug','route','icon','parent_id','sort_order'
    ];

    public function children()
    {
        return $this->hasMany(Module::class,'parent_id')->orderBy('sort_order');
    }

    public function parent()
    {
        return $this->belongsTo(Module::class,'parent_id');
    }


}
