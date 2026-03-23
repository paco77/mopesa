<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Order;

class OrderForm extends Form
{
    public $wip_id;
    public $wheel_side;
    public $wheel_type;
    public $pressure_min;
    public $pressure_max;
    public $manufacturer;
    public $manufacture_date;
    public $design;
    public $clase;
    public $serial_number;
    public $wheel_identifier;
    public $tape_size;
    public $wheel_distance;
    public $axle_id;
    public $size;
    public $grade;
    public $status;

    protected function rules()
    {
        return [
            'wip_id' => 'required',
            'wheel_side' => 'required',
            'wheel_type' => 'required',
            'pressure_min' => 'required',
            'pressure_max' => 'required',
            'manufacturer' => 'required',
            'manufacture_date' => 'required',
            'design' => 'required',
            'clase' => 'required',
            'serial_number' => 'required',
            'wheel_identifier' => 'required',
            'tape_size' => 'required',
            'wheel_distance' => 'required',
            'axle_id' => 'required',
            'size' => 'required',
            'grade' => 'required',
            'status' => 'required',
        ];
    }
    public function store()
    {
        Order::create($this->all());
    }
}
