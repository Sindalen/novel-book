<?php

namespace App\Livewire\Partials\Books;

use Livewire\Component;

class CoverName extends Component
{
    public function render()
    {
        return view('livewire.partials.books.cover-name', [
            'books' => [
                ['title' => 'The girl with dragon tatto', 'author' => 'Nova Liev', 'tag' => 'Fantasy'],
                ['title' => 'My boy thai', 'author' => 'Sopheak Sey', 'tag' => 'Romance'],
                ['title' => 'My dears Raksa', 'author' => 'Chantha Chhoun', 'tag' => 'Comedy'],
                ['title' => 'The girl with dragon tatto', 'author' => 'Nova Liev', 'tag' => 'Fantasy'],
                ['title' => 'My boy thai', 'author' => 'Sopheak Sey', 'tag' => 'Romance'],
                ['title' => 'My dears Raksa', 'author' => 'Chantha Chhoun', 'tag' => 'Comedy'],
            ]
        ]);
    }
}
