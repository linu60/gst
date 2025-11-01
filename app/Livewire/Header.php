<?php

namespace App\Livewire;

use Livewire\Component;
class Header extends Component
{
    public $showMenu = false;

    public function render()
    {
        return view('livewire.HOME.header');
    }
}
