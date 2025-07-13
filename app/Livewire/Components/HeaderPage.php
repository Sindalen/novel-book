<?php

namespace App\Livewire\Components;

use Livewire\Component;

class HeaderPage extends Component
{
    public string $title;


    public function render()
    {
        return view('livewire.components.header-page');
    }
}
