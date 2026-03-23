<?php

namespace App\Livewire\Orders;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;
use App\Models\Wheel;
use App\Models\Wip;

class IndexOrder extends Component
{
    use WithPagination;

    public bool $open = false;
    public ?Order $order = null;
    public array $form = [];
    public string $search = '';
    public string $statusFilter = '';
    public string $sortField = 'id';
    public string $sortDirection = 'desc';
    public bool $isRework = false;
    public bool $isDuplicate = false;
    public ?int $parentOrderId = null;
    public ?string $manufacture_month = null;
    public ?string $manufacture_year = null;

    protected $rules = [
        'form.wip_id' => 'required',
        'form.wheel_side' => 'required',
        'form.wheel_type' => 'required',
        'form.pressure_min' => 'required',
        'form.pressure_max' => 'required',
        'form.manufacturer' => 'required',
        'form.manufacture_date' => 'required',
        'form.design' => 'required',
        'form.clase' => 'required',
        'form.serial_number' => 'required',
        'form.wheel_identifier' => 'required',
        'form.tape_size' => 'required',
        'form.wheel_distance' => 'required',
        'form.axle_id' => 'required',
        'form.size' => 'required',
        'form.grade' => 'required',
        'form.status' => 'required',
    ];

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

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset(['search', 'statusFilter']);
        $this->resetPage();
    }

    public function getStatusBadgeClass($status)
    {
        return match ($status) {
                'PENDIENTE' => 'bg-yellow-100 text-yellow-800',
                'EN PROCESO' => 'bg-blue-100 text-blue-800',
                'FINALIZA CORRECTA' => 'bg-green-100 text-green-800',
                'FINALIZA CON INCIDENCIA' => 'bg-red-100 text-red-800',
                default => 'bg-gray-100 text-gray-800',
            };
    }

    public function edit($id)
    {
        $this->order = Order::findOrFail($id);

        $this->form = $this->order->only([
            'status',
            'wip',
            'wip_id',
            'wheel_side',
            'wheel_type',
            'pressure_min',
            'pressure_max',
            'manufacturer',
            'manufacture_date',
            'design',
            'clase',
            'serial_number',
            'wheel_identifier',
            'tape_size',
            'wheel_distance',
            'axle_id',
            'size',
            'grade',
        ]);

        if (!empty($this->form['manufacture_date'])) {
            $date = \Carbon\Carbon::parse($this->form['manufacture_date']);
            $this->manufacture_year = $date->format('Y');
            $this->manufacture_month = $date->format('m');
        }

        if (empty($this->form['wip_id']) && !empty($this->form['wip'])) {
            $wip = Wip::where('wip_code', $this->form['wip'])->first();
            $this->form['wip_id'] = $wip?->id;
        }

        $this->isRework = false;
        $this->parentOrderId = null;
        $this->open = true;
    }

    public function updateOrder()
    {
        if ($this->manufacture_year && $this->manufacture_month) {
            $this->form['manufacture_date'] = "{$this->manufacture_year}-{$this->manufacture_month}-01";
        }
        $this->validate();

        $wip = Wip::find($this->form['wip_id']);
        $this->form['wip'] = $wip ? $wip->wip_code : null;

        if ($this->isRework) {
            $newOrderData = $this->form;
            $newOrderData['parent_order_id'] = $this->parentOrderId;
            $newOrderData['re_trabajo'] = 0;
            $newOrderData['status'] = 'PENDIENTE';

            Order::create($newOrderData);

            // Update original order
            Order::where('id', $this->parentOrderId)->update(['re_trabajo' => 0]);

            $this->dispatch('swal:alert', [
                'type' => 'success',
                'title' => 'RETRABAJO CREADO',
                'text' => 'Se ha creado una nueva orden de retrabajo'
            ]);
        }
        elseif ($this->isDuplicate) {
            $newOrderData = $this->form;
            $newOrderData['re_trabajo'] = 0;
            $newOrderData['status'] = 'PENDIENTE';

            Order::create($newOrderData);

            $this->dispatch('swal:alert', [
                'type' => 'success',
                'title' => 'ORDEN DUPLICADA',
                'text' => 'Se ha creado una nueva orden a partir de la orden original'
            ]);
        }
        else {
            $this->order->update($this->form);
        }

        $this->close();
    }

    public function updated($property)
    {
        if ($property === 'form.wip_id' || $property === 'form.wheel_side') {
            $this->autoFillWheelDetails();
        }
    }

    private function autoFillWheelDetails()
    {
        if (empty($this->form['wip_id']) || empty($this->form['wheel_side'])) {
            return;
        }

        $wip = Wip::find($this->form['wip_id']);
        if (!$wip)
            return;

        $wheel = $this->form['wheel_side'] === 'right' ? $wip->right_wheel : $wip->left_wheel;

        if ($wheel) {
            $this->form['wheel_type'] = $wheel['wheel_type'] ?? '';
            $this->form['serial_number'] = $wheel['code'] ?? '';
            $this->form['size'] = $wheel['ancho'] ?? '';
            $this->form['grade'] = $wheel['material'] ?? '';
            $this->form['design'] = $wheel['diametro_nom'] ?? '';
            $this->form['clase'] = $wheel['profile'] ?? '';
        }
    }

    public function rework($id)
    {
        $this->order = Order::findOrFail($id);

        $this->form = $this->order->only([
            'status',
            'wip',
            'wip_id',
            'wheel_side',
            'wheel_type',
            'pressure_min',
            'pressure_max',
            'manufacturer',
            'manufacture_date',
            'design',
            'clase',
            'serial_number',
            'wheel_identifier',
            'tape_size',
            'wheel_distance',
            'axle_id',
            'size',
            'grade',
        ]);

        if (empty($this->form['wip_id']) && !empty($this->form['wip'])) {
            $wip = Wip::where('wip_code', $this->form['wip'])->first();
            $this->form['wip_id'] = $wip?->id;
        }

        $this->parentOrderId = $id;
        $this->isRework = true;
        $this->open = true;
    }

    public function close()
    {
        $this->reset(['open', 'order', 'form', 'isRework', 'isDuplicate', 'parentOrderId']);
    }

    public function duplicate($id)
    {
        $source = Order::findOrFail($id);

        $this->form = $source->only([
            'status',
            'wip',
            'wip_id',
            'wheel_side',
            'wheel_type',
            'pressure_min',
            'pressure_max',
            'manufacturer',
            'manufacture_date',
            'design',
            'clase',
            'serial_number',
            'wheel_identifier',
            'tape_size',
            'wheel_distance',
            'axle_id',
            'size',
            'grade',
        ]);

        if (empty($this->form['wip_id']) && !empty($this->form['wip'])) {
            $wip = Wip::where('wip_code', $this->form['wip'])->first();
            $this->form['wip_id'] = $wip?->id;
        }

        $this->isDuplicate = true;
        $this->isRework = false;
        $this->parentOrderId = null;
        $this->open = true;
    }

    public function render()
    {
        $orders = Order::query()->when($this->search, function ($query) {
            $query->where(function ($q) {
                    $q->where('status', 'like', "%{$this->search}%")
                        ->orWhere('id', 'like', "%{$this->search}%")
                        ->orWhere('serial_number', 'like', "%{$this->search}%");
                }
                );
            })->when($this->statusFilter, function ($query) {
            $query->where('status', $this->statusFilter);
        })->orderBy($this->sortField, $this->sortDirection)->paginate(15);

        $wheels = Wheel::orderBy('name')->get();
        $wips = Wip::orderBy('wip_code')->get();

        return view('livewire.orders.index', compact('orders', 'wheels', 'wips'));
    }
}