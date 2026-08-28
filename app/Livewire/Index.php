<?php

namespace App\Livewire;

use Livewire\Component;

class Index extends Component
{
    public $test_message = 'Hello New Project!';

    public function mount()
    {
        $this->test_message;
    }
    
    public function render()
    {
        return view('livewire.index');
    }
}
