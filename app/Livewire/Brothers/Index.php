<?php

namespace App\Livewire\Brothers;

use App\Models\Brother;
use App\Models\Congregation;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    public $brother_id = null;

    public $name = '';
    public $privilege = 6;
    public $genre = 0;
    public $age = null;

    public $marital_status = false;

    public $baptized = false;

    public $congregation_id = null;

    public $showformmodal = false;
    public $showdeletemodal = false;

    public function updatedPrivilege($value)
    {
        if ($value <= 4) {
            $this->baptized = true;
        }
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'privilege' => 'required|integer|max:255',
            'genre' => 'required|boolean',
            'age' => 'nullable|integer|min:0',
            'marital_status' => 'required|boolean',
            'baptized' => 'required|boolean',
            'congregation_id' => 'nullable|exists:congregations,id',
        ];
    }

    public function create()
    {
        $this->resetfields();
        $this->showformmodal = true;
    }

    public function edit(int $id)
    {
        $brothers = Brother::findOrFail($id);
        
        $this->brother_id = $brothers->id;
        $this->name = $brothers->name;
        $this->privilege = $brothers->privilege;
        $this->genre = $brothers->genre;
        $this->age = $brothers->age;
        $this->marital_status = (bool)$brothers->marital_status;
        $this->baptized = (bool)$brothers->baptized;
        $this->congregation_id = $brothers->congregation_id;

        $this->showformmodal = true;
    }

    public function save()
    {
        if ($this->privilege <= 4) {
            $this->baptized = true;
        }

        $validated = $this->validate();
        $validated['congregation_id'] = $this->congregation_id ?: null;

        if ($this->brother_id) {
            Brother::findOrFail($this->brother_id)->update($validated);
            session()->flash('msg', 'ok');
        } else {
            $validated['last_asignation'] = now();
            Brother::create($validated);
            session()->flash('msg', 'ok');
        }

        $this->closemodals();
    }

    public function confirmdelete(int $id)
    {
        $brothers = Brother::findOrFail($id);
        $this->brother_id = $brothers->id;
        $this->name = $brothers->name;
        $this->showdeletemodal = true;
    }

    public function delete()
    {
        if ($this->brother_id) {
            Brother::findOrFail($this->brother_id)->delete();
            session()->flash('msg', 'deleted');
        }

        $this->closemodals();
    }

    public function closemodals()
    {
        $this->showformmodal = false;
        $this->showdeletemodal = false;
        $this->resetfields();
    }

    private function resetfields()
    {
        $this->reset(['brother_id', 'name', 'age', 'congregation_id']);
        $this->privilege = 6;
        $this->genre = 0;
        $this->marital_status = false;
        $this->baptized = false;
        $this->resetvalidation();
    }

    public function render()
    {
        return view('livewire.brothers.index', [
            'brothers' => Brother::where('congregation_id', Auth::user()->congregation_id)->orderBy('name', 'asc')->get(),
            'congregations' => Congregation::orderBy('name', 'asc')->get(),
            'couples' => Brother::where('marital_status', true)->orderBy('name', 'asc')->get(),
        ]);
    }
}