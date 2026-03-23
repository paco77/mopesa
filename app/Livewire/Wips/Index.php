<?php

namespace App\Livewire\Wips;

use Livewire\Component;
use App\Models\Wip;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public bool $open = false;
    public bool $isEdit = false;
    public ?int $expandedWipId = null;
    public bool $showRegisterOrderModal = false;
    public ?Wip $wip = null;
    public string $search = '';
    public string $sortField = 'id';
    public string $sortDirection = 'desc';

    public ?string $wip_code = null;

    // Axle information
    public ?string $axle_code = null;
    public ?string $axle_size = null;
    public ?string $axle_grade = null;
    public ?string $axle_manufacturer = null;
    public ?string $axle_month = null;
    public ?string $axle_year = null;
    public ?string $axle_manufacturing_date = null;
    public string $axle_condition = 'Nuevo';

    // Order Form Data
    public array $orderForm = [
        'component_type' => 'Rueda',
        'wheel_side' => null,
        'condition' => 'Nuevo',
        'serial_number' => '',
        'size' => '',
        'clase' => '',
        'design' => '',
        'manufacturer' => '',
        'grade' => '',
        'has_gear' => 'No',
        'has_disc' => 'No',
        'inner_diameter' => '',
        'outer_diameter' => '',
        'pressure_min' => '',
        'pressure_max' => '',
        'tape_size' => '',
        'wheel_distance' => '',
        'start_time' => '',
        'operator' => '',
        'comments' => '',
        'parent_order_id' => null,
    ];

    protected function rules()
    {
        if ($this->showRegisterOrderModal) {
            return [
                'orderForm.component_type' => 'required|in:Rueda,Engrane,Disco,Balero',
                'orderForm.wheel_side' => 'nullable|required_if:orderForm.component_type,Rueda|in:Izquierda,Derecha',
                'orderForm.condition' => 'required|in:Nuevo,Reacondicionado,Segunda Mano',
                'orderForm.serial_number' => 'nullable|string|max:255',
                'orderForm.size' => 'nullable|string|max:255',
                'orderForm.clase' => 'nullable|string|max:255',
                'orderForm.design' => 'nullable|string|max:255',
                'orderForm.manufacturer' => 'nullable|string|max:255',
                'orderForm.grade' => 'nullable|in:A,B,C',
                'orderForm.has_gear' => 'nullable|in:Sí,No',
                'orderForm.has_disc' => 'nullable|in:Sí,No',
                'orderForm.inner_diameter' => 'nullable|string|max:255',
                'orderForm.outer_diameter' => 'nullable|string|max:255',
                'orderForm.pressure_min' => 'nullable|string|max:255',
                'orderForm.pressure_max' => 'nullable|string|max:255',
                'orderForm.tape_size' => 'nullable|string|max:255',
                'orderForm.wheel_distance' => 'nullable|string|max:255',
                'orderForm.start_time' => 'nullable|date',
                'orderForm.operator' => 'nullable|string|max:255',
                'orderForm.comments' => 'nullable|string',
                'orderForm.parent_order_id' => 'nullable|integer',
            ];
        }

        return [
            'wip_code' => 'nullable|string|max:255',
            'axle_code' => 'nullable|string|max:255',
            'axle_size' => 'nullable|string|max:255',
            'axle_grade' => 'nullable|string|max:255',
            'axle_manufacturer' => 'nullable|string|max:255',
            'axle_manufacturing_date' => 'nullable|date',
            'axle_condition' => 'required|in:Nuevo,Reacondicionado,Segunda Mano',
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
        $this->wip = Wip::findOrFail($id);
        $this->wip_code = $this->wip->wip_code;

        $this->axle_code = $this->wip->axle_code;
        $this->axle_size = $this->wip->axle_size;
        $this->axle_grade = $this->wip->axle_grade;
        $this->axle_manufacturer = $this->wip->axle_manufacturer;
        if ($this->wip->axle_manufacturing_date) {
            $date = \Carbon\Carbon::parse($this->wip->axle_manufacturing_date);
            $this->axle_year = $date->format('Y');
            $this->axle_month = $date->format('m');
            $this->axle_manufacturing_date = $date->format('Y-m');
        }
        $this->axle_condition = $this->wip->axle_condition ?? 'Nuevo';

        $this->isEdit = true;
        $this->open = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'wip_code' => $this->wip_code,
            'axle_code' => $this->axle_code,
            'axle_size' => $this->axle_size,
            'axle_grade' => $this->axle_grade,
            'axle_manufacturer' => $this->axle_manufacturer,
            'axle_manufacturing_date' => ($this->axle_year && $this->axle_month) ? "{$this->axle_year}-{$this->axle_month}-01" : null,
            'axle_condition' => $this->axle_condition,
        ];

        if ($this->isEdit && $this->wip) {
            $this->wip->update($data);
        }
        else {
            Wip::create($data);
        }

        $this->close();
    }

    public function showOrders($id)
    {
        if ($this->expandedWipId === $id) {
            $this->expandedWipId = null;
        }
        else {
            $this->expandedWipId = $id;
        }
    }

    public function createOrder($id)
    {
        $this->wip = Wip::findOrFail($id);
        $this->resetOrderForm();
        $this->showRegisterOrderModal = true;
    }

    public function openReworkModal($id)
    {
        $order = \App\Models\Order::findOrFail($id);
        $this->wip = Wip::findOrFail($order->wip_id);

        $this->orderForm = [
            'component_type' => $order->wheel_type ?? 'Rueda',
            'wheel_side' => $order->wheel_side,
            'condition' => $order->status ?? 'Nuevo',
            'serial_number' => $order->serial_number,
            'size' => $order->size,
            'clase' => $order->clase ?? $order->class,
            'design' => $order->design,
            'manufacturer' => $order->manufacturer,
            'grade' => $order->grade,
            'has_gear' => $order->has_gear ?? 'No',
            'has_disc' => $order->has_disc ?? 'No',
            'inner_diameter' => $order->inner_diameter,
            'outer_diameter' => $order->outer_diameter,
            'pressure_min' => $order->pressure_min,
            'pressure_max' => $order->pressure_max,
            'tape_size' => $order->tape_size,
            'wheel_distance' => $order->wheel_distance,
            'start_time' => $order->start_time ?\Carbon\Carbon::parse($order->start_time)->format('Y-m-d\TH:i') : null,
            'operator' => $order->operador ?? $order->operator,
            'comments' => $order->comentario,
            'parent_order_id' => $order->id,
        ];

        $this->showRegisterOrderModal = true;
    }

    public function saveOrder()
    {
        $this->validate();

        \App\Models\Order::create([
            'wip_id' => $this->wip->id,
            'wip' => $this->wip->wip_code,
            'wheel_type' => $this->orderForm['component_type'],
            'wheel_side' => $this->orderForm['component_type'] === 'Rueda' ? $this->orderForm['wheel_side'] : null,
            'status' => $this->orderForm['condition'],
            'manufacturer' => $this->orderForm['manufacturer'],
            'design' => $this->orderForm['design'],
            'class' => $this->orderForm['clase'],
            'wheel_identifier' => '',
            'axle_id' => $this->wip->axle_code,
            'size' => $this->orderForm['size'],
            'grade' => $this->orderForm['grade'],
            'has_gear' => $this->orderForm['component_type'] === 'Rueda' ? $this->orderForm['has_gear'] : null,
            'has_disc' => $this->orderForm['component_type'] === 'Rueda' ? $this->orderForm['has_disc'] : null,
            'inner_diameter' => in_array($this->orderForm['component_type'], ['Engrane', 'Disco', 'Balero']) ? $this->orderForm['inner_diameter'] : null,
            'outer_diameter' => in_array($this->orderForm['component_type'], ['Engrane', 'Disco', 'Balero']) ? $this->orderForm['outer_diameter'] : null,
            'serial_number' => $this->orderForm['serial_number'],
            'pressure_min' => $this->orderForm['pressure_min'],
            'pressure_max' => $this->orderForm['pressure_max'],
            'start_time' => $this->orderForm['start_time'] ?: null,
            'end_time' => null,
            'operador' => $this->orderForm['operator'],
            'comentario' => $this->orderForm['comments'],
            'parent_order_id' => $this->orderForm['parent_order_id'] ?? null,
            'manufacture_date' => now()->format('Y-m-d'),
            'tape_size' => $this->orderForm['component_type'] === 'Rueda' ? $this->orderForm['tape_size'] : null,
            'wheel_distance' => $this->orderForm['component_type'] === 'Rueda' ? $this->orderForm['wheel_distance'] : null,
        ]);

        if (!empty($this->orderForm['parent_order_id'])) {
            \App\Models\Order::where('id', $this->orderForm['parent_order_id'])->update(['re_trabajo' => 0]);
        }

        $this->closeRegisterOrder();
        $this->dispatch('notify', 'Orden registrada con éxito');
    }

    public function delete($id)
    {
        Wip::findOrFail($id)->delete();
    }

    public function close()
    {
        $this->resetForm();
        $this->open = false;
        $this->isEdit = false;
        $this->wip = null;
    }

    public function closeOrdersModal()
    {
        $this->expandedWipId = null;
    }

    public function closeRegisterOrder()
    {
        $this->showRegisterOrderModal = false;
        $this->wip = null;
        $this->resetOrderForm();
    }

    private function resetOrderForm()
    {
        $this->orderForm = [
            'component_type' => 'Rueda',
            'wheel_side' => null,
            'condition' => 'Nuevo',
            'serial_number' => '',
            'size' => '',
            'clase' => '',
            'design' => '',
            'manufacturer' => '',
            'grade' => '',
            'has_gear' => 'No',
            'has_disc' => 'No',
            'inner_diameter' => '',
            'outer_diameter' => '',
            'pressure_min' => '',
            'pressure_max' => '',
            'tape_size' => '',
            'wheel_distance' => '',
            'start_time' => '',
            'operator' => '',
            'comments' => '',
            'parent_order_id' => null,
        ];
    }

    private function resetForm()
    {
        $this->wip_code = null;
        $this->axle_code = null;
        $this->axle_size = null;
        $this->axle_grade = null;
        $this->axle_manufacturer = null;
        $this->axle_month = null;
        $this->axle_year = null;
        $this->axle_manufacturing_date = null;
        $this->axle_condition = 'Nuevo';
    }

    public function render()
    {
        $wips = Wip::query()
            ->where(function ($query) {
            $query->where('wip_code', 'like', "%{$this->search}%")
                ->orWhere('axle_code', 'like', "%{$this->search}%")
                ->orWhere('axle_manufacturer', 'like', "%{$this->search}%");
        })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(15);

        $wheels = \App\Models\Wheel::all();
        $operators = \App\Models\Operator::all();

        return view('livewire.wips.index', compact('wips', 'wheels', 'operators'));
    }
}
