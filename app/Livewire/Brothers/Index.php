<?php

namespace App\Livewire;

use App\Models\Brothers;
use App\Models\Congregation;
use Livewire\Component;
use Livewire\Attributes\Validate;

class BrotherssManager extends Component
{
    public ?int $Brothers_id = null;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string')]
    public string $privilege = 'Participante';

    #[Validate('required|integer|in:0,1')]
    public int $genre = 0;

    #[Validate('required|integer|min:0|max:120')]
    public ?int $age = null;

    #[Validate('required|boolean')]
    public bool $marital_status = false;

    #[Validate('required|boolean')]
    public bool $baptized = false;

    #[Validate('nullable|integer')]
    public ?int $Congregation_id = null;

    public bool $showFormModal = false;
    public bool $showDeleteModal = false;

    public function render()
    {
        return view('livewire.brothers.index', [
            'hermanos' => Brothers::with('Congregation')->orderBy('name', 'asc')->get(),
            'Congregations' => Congregation::orderBy('name', 'asc')->get(),
        ]);
    }

    public function create(): void
    {
        $this->resetFields();
        $this->showFormModal = true;
    }

    public function edit(int $id): void
    {
        $Brothers = Brothers::findOrFail($id);
        
        $this->Brothers_id = $Brothers->id;
        $this->name = $Brothers->name;
        $this->privilege = $Brothers->privilege;
        $this->genre = $Brothers->genre;
        $this->age = $Brothers->age;
        $this->marital_status = (bool)$Brothers->marital_status;
        $this->baptized = (bool)$Brothers->baptized;
        $this->Congregation_id = $Brothers->Congregation_id;

        $this->showFormModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate();
        $validated['Congregation_id'] = $this->Congregation_id ?: null;

        if ($this->Brothers_id) {
            Brothers::findOrFail($this->Brothers_id)->update($validated);
            session()->flash('msg', 'ok');
        } else {
            $validated['last_asignation'] = now();
            Brothers::create($validated);
            session()->flash('msg', 'ok');
        }

        $this->closeModals();
    }

    public function confirmDelete(int $id): void
    {
        $Brothers = Brothers::findOrFail($id);
        $this->Brothers_id = $Brothers->id;
        $this->name = $Brothers->name;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        if ($this->Brothers_id) {
            Brothers::findOrFail($this->Brothers_id)->delete();
            session()->flash('msg', 'deleted');
        }

        $this->closeModals();
    }

    public function closeModals(): void
    {
        $this->showFormModal = false;
        $this->showDeleteModal = false;
        $this->resetFields();
    }

    private function resetFields(): void
    {
        $this->reset(['Brothers_id', 'name', 'age', 'Congregation_id']);
        $this->privilege = 'Participante';
        $this->genre = 0;
        $this->marital_status = false;
        $this->baptized = false;
        $this->resetValidation();
    }

  
}