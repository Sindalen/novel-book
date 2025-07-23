<?php

namespace App\Livewire\Partials\Books;

use Livewire\Component;

class CoverName extends Component
{
    public array $genres = ['Romance', 'Fantasy', 'Investigation', 'Completed', 'Recently Completed'];
    public string $selectedGenre = 'Romance';

    public array $novels = [
        ['rank' => 1, 'title' => 'Name book', 'author' => 'Author Name', 'views' => '100k', 'likes' => '1000', 'description' => 'After looking around, I saw that there were...', 'cover' => 'S'],
        ['rank' => 2, 'title' => 'Name book', 'author' => 'Author Name', 'views' => '100k', 'likes' => '1000', 'description' => 'After looking around, I saw that there were...', 'cover' => 'S'],
        ['rank' => 3, 'title' => 'Name book', 'author' => 'Author Name', 'views' => '100k', 'likes' => '1000', 'description' => 'After looking around, I saw that there were...', 'cover' => 'S'],
    ];

    public function selectGenre(string $genre)
    {
        $this->selectedGenre = $genre;
        
    }

    public function render()
    {
        return view('livewire.partials.books.cover-name', [
            'books' => [
                ['title' => 'The girl with dragon tatto', 'author' => 'Nova Liev', 'tag' => 'Fantasy', 'status' => 'New', 'total_ep' => '17'],
                ['title' => 'Sakamoto Days', 'author' => 'Sopheak Sey', 'tag' => 'Romance', 'status' => 'UP', 'total_ep' => '17'],
                ['title' => 'One punch man', 'author' => 'Chantha Chhoun', 'tag' => 'Comedy', 'status' => 'End', 'total_ep' => '17'],
                ['title' => 'The girl with dragon tatto', 'author' => 'Nova Liev', 'tag' => 'Fantasy', 'status' => 'New', 'total_ep' => '17'],
                ['title' => 'Sakamoto Days', 'author' => 'Sopheak Sey', 'tag' => 'Romance', 'status' => 'UP', 'total_ep' => '17'],
                ['title' => 'One punch man', 'author' => 'Chantha Chhoun', 'tag' => 'Comedy', 'status' => 'End', 'total_ep' => '17'],
            ]
        ]);
    }
}
