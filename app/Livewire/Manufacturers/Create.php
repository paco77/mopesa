<?php

namespace App\Livewire\Manufacturers;

use Livewire\Component;
use App\Models\Manufacturer;
use App\Livewire\Forms\ManufacturerForm;

class Create extends Component
{

    public ManufacturerForm $form;

    public function store()
    {
        $this->form->validate(); 



        Manufacturer::create($this->form->all());

        session()->flash('success', 'Manufacturer creado correctamente');
        $this->redirectRoute('manufacturers.index', navigate: true);
    }
    public function render()
    {
        return view('livewire.manufacturers.create');
    }
}
