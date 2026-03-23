<?php

namespace App\Livewire\Orders;

use Livewire\Component;
use App\Models\Order;
use App\Models\Wheel;

class Edit extends Component
{
    public $open = false;
    public $orderId;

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

    protected $listeners = ['edit' => 'loadOrder'];

    public function loadOrder($data)
    {
        $order = Order::findOrFail($data['id']);

        $this->orderId = $order->id;
        $this->status = $order->status;
        $this->wheel_type = $order->wheel_type;
        $this->pressure_min = $order->pressure_min;
        $this->pressure_max = $order->pressure_max;
        $this->manufacturer = $order->manufacturer;
        $this->manufacturer_data = $order->manufacturer_data;
        $this->design = $order->design;
        $this->clase = $order->clase;
        $this->wheel_identifier = $order->wheel_identifier;
        $this->tape_size = $order->tape_size;
        $this->serial_number = $order->serial_number;
        $this->wheel_distance = $order->wheel_distance;
        $this->axle_id = $order->axle_id;
        $this->size = $order->size;
        $this->grade = $order->grade;

        $this->open = true;
    }

    public function update()
    {
        $this->validate([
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

        ]);

        Order::findOrFail($this->orderId)->update([
            'status' => $this->status,
            'wheel_type' => $this->wheel_type,
            'pressure_min' => $this->pressure_min,
            'pressure_max' => $this->pressure_max,
            'manufacturer ' => $this->manufacturer,
            'manufacturer_data ' => $this->manufacturer_data,
            'design ' => $this->design,
            'clase ' => $this->clase,
            'wheel_identifier' => $this->wheel_identifier,
            'tape_size' => $this->tape_size,
            'serial_number ' => $this->serial_number,
            'wheel_distance' => $this->wheel_distance,
            'axle_id' => $this->axle_id,
            'size' => $this->size,
            'grade' => $this->grade
        ]);

        $this->dispatch('order-updated');
        $this->open = false;
    }
    public function render()
    {
        $wheels = Wheel::orderBy('name')->get();
        return view('livewire.orders.edit', compact('wheels'));
    }
}
