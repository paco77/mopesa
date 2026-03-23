<?php

namespace App\Livewire\Orders;

use Livewire\Component;
use App\Models\Order;

class ShowOrder extends Component
{
    public Order $order;

    public function mount(Order $order)
    {
        $this->order = $order;
    }

    public function render()
    {
        $wipModel = $this->order->wipModel;

        // Fallback 1: search by code if relationship is not directly set (for existing orders)
        if (!$wipModel && $this->order->wip) {
            $wipModel = \App\Models\Wip::where('wip_code', $this->order->wip)->first();
        }

        $wheelSide = $this->order->wheel_side;
        $wipWheel = null;

        if ($wipModel) {
            // Fallback 2: if wheel_side is missing, try to guess it by matching serial number
            if (!$wheelSide && $this->order->serial_number) {
                if (isset($wipModel->right_wheel['code']) && $wipModel->right_wheel['code'] === $this->order->serial_number) {
                    $wheelSide = 'right';
                }
                elseif (isset($wipModel->left_wheel['code']) && $wipModel->left_wheel['code'] === $this->order->serial_number) {
                    $wheelSide = 'left';
                }
            }

            if ($wheelSide) {
                $wipWheel = $wheelSide === 'right'
                    ? $wipModel->right_wheel
                    : $wipModel->left_wheel;
            }
        }

        return view('livewire.orders.show-order', [
            'wipWheel' => $wipWheel,
            'guessedSide' => $wheelSide
        ]);
    }
}
