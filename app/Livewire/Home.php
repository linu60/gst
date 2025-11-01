<?php

namespace App\Livewire;

use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        return view('livewire.HOME.home')
            ->layout('components.layouts.app');
    }
}


