<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manufacturer extends Model
{
    protected $fillable =[
        'code',
        'name',
        'type',
        'country',
        'state',
        'contact',
        'email',
        'phone',
        'norms',
        'certifications'
    ];
}
