<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wheel extends Model
{
    protected $fillable = [
        'selector',
        'name',
        'wheel_type',
        'diametro_nom',
        'ancho',
        'profile',
        'material',
        'codigo',
        'manufacturer_id',
        'status',
        'norma_aplicable',
        'clase',
        'diseno',
        'engrane',
        'disco',
        'observaciones',
    ];

    public function manufacturer()
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function wips()
    {
        return $this->hasMany(Wip::class);
    }
}
