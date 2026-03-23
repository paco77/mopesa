<?php

namespace App\Livewire\Operators;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Operator;

class IndexOperator extends Component
{
    use WithPagination;

    public bool $open = false;
    public bool $isEdit = false;
    public ?Operator $operator = null;
    public string $search = '';
    public string $sortField = 'id';
    public string $sortDirection = 'desc';

    public string $name = '';
    public ?string $phone = null;
    public ?string $turno = null;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'turno' => 'nullable|string|max:100',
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
        $this->operator = Operator::findOrFail($id);
        $this->name = $this->operator->name;
        $this->phone = $this->operator->phone;
        $this->turno = $this->operator->turno;
        $this->isEdit = true;
        $this->open = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->isEdit && $this->operator) {
            $this->operator->update([
                'name' => $this->name,
                'phone' => $this->phone,
                'turno' => $this->turno,
            ]);
        }
        else {
            Operator::create([
                'name' => $this->name,
                'phone' => $this->phone,
                'turno' => $this->turno,
            ]);
        }

        $this->close();
    }

    public function delete($id)
    {
        Operator::findOrFail($id)->delete();
    }

    public function close()
    {
        $this->resetForm();
        $this->open = false;
        $this->isEdit = false;
        $this->operator = null;
    }

    private function resetForm()
    {
        $this->name = '';
        $this->phone = null;
        $this->turno = null;
    }

    public function render()
    {
        $operators = Operator::query()
            ->when($this->search, function ($query) {
            $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('phone', 'like', "%{$this->search}%")
                        ->orWhere('turno', 'like', "%{$this->search}%");
                }
                );
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(15);

        return view('livewire.operators.index', compact('operators'));
    }
}
