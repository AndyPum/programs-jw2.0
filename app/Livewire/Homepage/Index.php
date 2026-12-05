<?php

namespace App\Livewire\Homepage;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.homepage.index')->layout('layouts.public', ['title' => 'Home']);
    }
}
