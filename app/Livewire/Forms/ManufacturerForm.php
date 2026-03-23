<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class ManufacturerForm extends Form
{
    public string $code='';
    public string $name='';
    public string $type='';
    public string $country='';
    public string $state='';
    public string $contact='';
    public string $email='';
    public string $phone='';
    public string $norms='';
    public string $certifications='';

    public function rules(): array
    {
        return [
            'code' => 'required|string|max:50|unique:manufacturers,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:RUEDAS,EJES,AMBOS',
            'country' => 'required|string|max:100',
            'state' => 'required|in:HOMOLOGADO,ACTIVE,INACTIVE',
            'contact' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:50',
            'norms' => 'nullable|string',
            'certifications' => 'nullable|string',
        ];
    }
}
