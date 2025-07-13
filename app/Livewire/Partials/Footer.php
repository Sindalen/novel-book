<?php

namespace App\Livewire\Partials;

use Livewire\Component;

class Footer extends Component
{
    public $activeTab = 'home'; // Default active tab

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.partials.footer');
    }
}

