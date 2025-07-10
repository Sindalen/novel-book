<?php

namespace App\Livewire;

use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        return view('livewire.home', [
            'spotlights' => [
                ['title' => 'X banner by Admin'],
                ['title' => 'Y banner by Admin']
            ]
        ]);
    }
}
