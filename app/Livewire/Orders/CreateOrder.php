<?php

namespace App\Livewire\Orders;

use Livewire\Component;
use App\Livewire\Forms\OrderForm;
use App\Models\Wip;

class CreateOrder extends Component
{
    public OrderForm $form;

    public function mount()
    {

        $this->form = new OrderForm($this, 'form');
    }

    public function storeOrder()
    {
        $this->form->validate();

        // Find the WIP to save its code in the 'wip' column of orders
        $wip = Wip::find($this->form->wip_id);

        $data = $this->form->all();
        $data['wip'] = $wip ? $wip->wip_code : null;
        $data['wip_id'] = $this->form->wip_id;
        $data['wheel_side'] = $this->form->wheel_side;

        \App\Models\Order::create($data);

        return redirect()->route('orders.index');
    }

    public function updated($property)
    {
        if ($property === 'form.wip_id' || $property === 'form.wheel_side') {
            $this->autoFillWheelDetails();
        }
    }

    private function autoFillWheelDetails()
    {
        if (!$this->form->wip_id || !$this->form->wheel_side) {
            return;
        }

        $wip = Wip::find($this->form->wip_id);
        if (!$wip)
            return;

        $wheel = $this->form->wheel_side === 'right' ? $wip->right_wheel : $wip->left_wheel;

        if ($wheel) {
            $this->form->wheel_type = $wheel['wheel_type'] ?? '';
            $this->form->serial_number = $wheel['code'] ?? '';
            $this->form->size = $wheel['ancho'] ?? '';
            $this->form->grade = $wheel['material'] ?? '';
            $this->form->design = $wheel['diametro_nom'] ?? '';
            $this->form->clase = $wheel['profile'] ?? '';
        }
    }

    public function render()
    {
        $wips = Wip::orderBy('wip_code')->get();
        return view('livewire.orders.create-order', compact('wips'));
    }
}
