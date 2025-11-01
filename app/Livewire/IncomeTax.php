<?php

namespace App\Livewire;

use Livewire\Component;

class IncomeTax extends Component
{
    public function render()
    {
        return view('livewire.INCOMETAX.income-tax')
        ->layout('components.layouts.app');
    }
}

