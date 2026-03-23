<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wip extends Model
{
    protected $fillable = [
        'wip_code',
        'axle_code',
        'axle_size',
        'axle_grade',
        'axle_manufacturer',
        'axle_manufacturing_date',
        'axle_condition',
    ];
    public function orders()
    {
        return $this->hasMany(Order::class , 'wip_id');
    }
}
