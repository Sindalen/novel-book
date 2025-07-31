<?php

namespace App\Livewire\Partials\Books;

use Livewire\Component;

class CoverDetail extends Component
{
    public function render()
    {
        return view('livewire.partials.books.cover-detail', [
            'books' => [
                ['title' => 'Sakamoto Days', 'author' => 'Sopheak Sey', 'tag' => 'Romance', 'status' => 'UP', 'total_ep' => '17'],
            ]
        ]);
    }
}
