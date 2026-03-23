<?php
namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Wheel;

class WheelForm extends Form
{
    public $selector;
    public $name;
    public $wheel_type;
    public $diametro_nom;
    public $ancho;
    public $profile;
    public $material;

    protected function rules()
    {
        return [
            'selector' => 'required',
            'name' => 'required',
            'wheel_type' => 'required',
            'diametro_nom' => 'required',
            'ancho' => 'required',
            'profile' => 'required',
            'material' => 'required',
        ];
    }

    public function store()
    {
        Wheel::create($this->all());
    }
}
