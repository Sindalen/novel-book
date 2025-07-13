<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Illuminate\Support\Facades\Redirect;

class HeaderPage extends Component
{
    public function goBack()
    {
        return redirect()->back();
    }

    public function render()
    {
        return view('livewire.components.header-page');
    }
}
