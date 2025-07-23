<?php

namespace App\Livewire\Partials\Books;

use Livewire\Component;

class HeaderBook extends Component
{
    public string $title;
    public string $icon;
    
    public function render()
    {
        return view('livewire.partials.books.header-book');
    }
}
