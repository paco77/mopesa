<?php

namespace App\Livewire\Wheels;

use Livewire\Component;
use App\Models\Wheel;
use App\Models\Manufacturer;
use Livewire\WithPagination;

class IndexWheel extends Component
{
    use WithPagination;

    public bool $open = false;
    public bool $openShow = false;
    public bool $isEdit = false;
    public ?Wheel $wheel = null;
    public string $search = '';
    public string $sortField = 'id';
    public string $sortDirection = 'desc';

    public ?string $selector = null;
    public string $name = '';
    public ?string $wheel_type = null;
    public ?string $diametro_nom = null;
    public ?string $ancho = null;
    public ?string $profile = null;
    public ?string $material = null;

    // Nuevos campos
    public ?string $codigo = null;
    public ?int $manufacturer_id = null;
    public string $status = 'Activo';
    public ?string $norma_aplicable = null;
    public ?string $clase = null;
    public ?string $diseno = null;
    public bool $engrane = false;
    public bool $disco = false;
    public ?string $observaciones = null;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'selector' => 'nullable|string|max:255',
            'wheel_type' => 'nullable|string|max:255',
            'diametro_nom' => 'nullable|string|max:255',
            'ancho' => 'nullable|string|max:255',
            'profile' => 'nullable|string|max:255',
            'material' => 'nullable|string|max:255',
            'codigo' => 'nullable|string|max:255',
            'manufacturer_id' => 'nullable|exists:manufacturers,id',
            'status' => 'required|string|in:Activo,Inactivo',
            'norma_aplicable' => 'nullable|string|max:255',
            'clase' => 'nullable|string|max:255',
            'diseno' => 'nullable|string|max:255',
            'engrane' => 'boolean',
            'disco' => 'boolean',
            'observaciones' => 'nullable|string',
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
        $this->wheel = Wheel::findOrFail($id);
        $this->selector = $this->wheel->selector;
        $this->name = $this->wheel->name ?? '';
        $this->wheel_type = $this->wheel->wheel_type;
        $this->diametro_nom = $this->wheel->diametro_nom;
        $this->ancho = $this->wheel->ancho;
        $this->profile = $this->wheel->profile;
        $this->material = $this->wheel->material;

        $this->codigo = $this->wheel->codigo;
        $this->manufacturer_id = $this->wheel->manufacturer_id;
        $this->status = $this->wheel->status;
        $this->norma_aplicable = $this->wheel->norma_aplicable;
        $this->clase = $this->wheel->clase;
        $this->diseno = $this->wheel->diseno;
        $this->engrane = (bool)$this->wheel->engrane;
        $this->disco = (bool)$this->wheel->disco;
        $this->observaciones = $this->wheel->observaciones;

        $this->isEdit = true;
        $this->open = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'selector' => $this->selector,
            'name' => $this->name,
            'wheel_type' => $this->wheel_type,
            'diametro_nom' => $this->diametro_nom,
            'ancho' => $this->ancho,
            'profile' => $this->profile,
            'material' => $this->material,
            'codigo' => $this->codigo,
            'manufacturer_id' => $this->manufacturer_id,
            'status' => $this->status,
            'norma_aplicable' => $this->norma_aplicable,
            'clase' => $this->clase,
            'diseno' => $this->diseno,
            'engrane' => $this->engrane,
            'disco' => $this->disco,
            'observaciones' => $this->observaciones,
        ];

        if ($this->isEdit && $this->wheel) {
            $this->wheel->update($data);
        }
        else {
            Wheel::create($data);
        }

        $this->close();
    }

    public function delete($id)
    {
        Wheel::findOrFail($id)->delete();
    }

    public function show($id)
    {
        $this->wheel = Wheel::with('manufacturer')->findOrFail($id);
        $this->openShow = true;
    }

    public function closeShow()
    {
        $this->openShow = false;
        $this->wheel = null;
    }

    public function close()
    {
        $this->resetForm();
        $this->open = false;
        $this->isEdit = false;
        $this->wheel = null;
    }

    private function resetForm()
    {
        $this->selector = null;
        $this->name = '';
        $this->wheel_type = null;
        $this->diametro_nom = null;
        $this->ancho = null;
        $this->profile = null;
        $this->material = null;
        $this->codigo = null;
        $this->manufacturer_id = null;
        $this->status = 'Activo';
        $this->norma_aplicable = null;
        $this->clase = null;
        $this->diseno = null;
        $this->engrane = false;
        $this->disco = false;
        $this->observaciones = null;
    }

    public function render()
    {
        $wheels = Wheel::query()
            ->with('manufacturer')
            ->when($this->search, function ($query) {
            $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('codigo', 'like', "%{$this->search}%")
                        ->orWhere('selector', 'like', "%{$this->search}%")
                        ->orWhere('wheel_type', 'like', "%{$this->search}%")
                        ->orWhere('material', 'like', "%{$this->search}%");
                }
                );
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(15);

        $manufacturers = Manufacturer::all();

        return view('livewire.wheels.index', compact('wheels', 'manufacturers'));
    }
}
