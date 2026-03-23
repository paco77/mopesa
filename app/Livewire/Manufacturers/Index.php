<?php

namespace App\Livewire\Manufacturers;

use Livewire\Component;
use App\Models\Manufacturer;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public bool $open = false;
    public bool $isEdit = false;
    public ?Manufacturer $manufacturer = null;
    public string $search = '';
    public string $sortField = 'id';
    public string $sortDirection = 'desc';

    public string $code = '';
    public string $name = '';
    public ?string $email = null;
    public ?string $contact = null;
    public ?string $phone = null;
    public ?string $type = null;
    public ?string $country = null;
    public ?string $state = null;
    public ?string $norms = null;
    public ?string $certifications = null;

    protected function rules()
    {
        return [
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'contact' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'type' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'norms' => 'nullable|string|max:255',
            'certifications' => 'nullable|string|max:255',
        ];
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        }
        else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset(['search']);
        $this->resetPage();
    }

    public function create()
    {
        $this->resetForm();
        $this->isEdit = false;
        $this->open = true;
    }

    public function edit($id)
    {
        $this->manufacturer = Manufacturer::findOrFail($id);
        $this->code = $this->manufacturer->code ?? '';
        $this->name = $this->manufacturer->name ?? '';
        $this->email = $this->manufacturer->email;
        $this->contact = $this->manufacturer->contact;
        $this->phone = $this->manufacturer->phone;
        $this->type = $this->manufacturer->type;
        $this->country = $this->manufacturer->country;
        $this->state = $this->manufacturer->state;
        $this->norms = $this->manufacturer->norms;
        $this->certifications = $this->manufacturer->certifications;
        $this->isEdit = true;
        $this->open = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'code' => $this->code,
            'name' => $this->name,
            'email' => $this->email,
            'contact' => $this->contact,
            'phone' => $this->phone,
            'type' => $this->type,
            'country' => $this->country,
            'state' => $this->state,
            'norms' => $this->norms,
            'certifications' => $this->certifications,
        ];

        if ($this->isEdit && $this->manufacturer) {
            $this->manufacturer->update($data);
        }
        else {
            Manufacturer::create($data);
        }

        $this->close();
    }

    public function delete($id)
    {
        Manufacturer::findOrFail($id)->delete();
    }

    public function close()
    {
        $this->resetForm();
        $this->open = false;
        $this->isEdit = false;
        $this->manufacturer = null;
    }

    private function resetForm()
    {
        $this->code = '';
        $this->name = '';
        $this->email = null;
        $this->contact = null;
        $this->phone = null;
        $this->type = null;
        $this->country = null;
        $this->state = null;
        $this->norms = null;
        $this->certifications = null;
    }

    public function render()
    {
        $manufacturers = Manufacturer::query()
            ->when($this->search, function ($query) {
            $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('code', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%")
                        ->orWhere('contact', 'like', "%{$this->search}%");
                }
                );
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(15);

        return view('livewire.manufacturers.index', compact('manufacturers'));
    }
}
