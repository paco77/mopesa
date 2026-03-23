<?php

namespace App\Livewire\Wheels;

use Livewire\Component;
use App\Livewire\Forms\WheelForm;

class CreateWheel extends Component
{
    public WheelForm $form;

    public function mount()
    {
       
        $this->form = new WheelForm($this, 'form');
    }

    public function storeWheel()
    {
        $this->validate();
        $this->form->store();
    }

    public function render()
    {
        return view('livewire.wheels.create');
    }
}
