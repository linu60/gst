<?php

namespace App\Livewire;

use Livewire\Component;

class Gst extends Component
{
    public function render()
    {
        return view('livewire.GST.gst')
            ->layout('components.layouts.app');
    }
}

