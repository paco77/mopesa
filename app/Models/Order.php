<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'wheel_type',
        'pressure_min',
        'pressure_max',
        'pressure_min_real',
        'pressure_max_real',
        'manufacturer',
        'manufacture_date',
        'design',
        'clase',
        'serial_number',
        'wheel_identifier',
        'tape_size',
        'wheel_distance',
        'axle_id',
        'size',
        'grade',
        'status',
        'tiempo',
        're_trabajo',
        'operador',
        'turno',
        'comentario',
        'parent_order_id',
        'length_recorded',
        'wip',
        'wip_id',
        'wheel_side',
        'start_time',
        'end_time',
        'has_gear',
        'has_disc',
        'inner_diameter',
        'outer_diameter',
    ];

    public function wipModel()
    {
        return $this->belongsTo(Wip::class , 'wip_id');
    }
}
