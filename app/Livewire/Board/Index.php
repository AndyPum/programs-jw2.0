<?php

namespace App\Livewire\Board;

use App\Models\Congregation;
use Livewire\Component;

class Index extends Component
{
    public ?Congregation $congregation = null;

    public function mount()
    {
        $congregationId = request()->cookie('verified_congregation_id');

        if (!$congregationId) {
            return redirect()->route('code.verify');
        }

        $this->congregation = Congregation::find($congregationId);
        // dd($this->congregation);
    }
    
    public function render()
    {
        return view('livewire.board.index')
            ->layout('layouts.guest', [
                'congregation' => $this->congregation,
            ]);
    }
}
