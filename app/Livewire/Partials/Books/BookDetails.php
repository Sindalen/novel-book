<?php

namespace App\Livewire\Partials\Books;

use Livewire\Component;

class BookDetails extends Component
{
    public string $tab = 'description';
    public function selectTab($tab)
    {
        $this->tab = $tab;
    }

    public array $genres = ['Romance', 'Fantasy', 'Investigation', 'Completed', 'Recently Completed'];
    public string $selectedGenre = 'Romance';

    public array $novels = [
        ['views' => '100k', 'likes' => '1000', 'total-review' => '4.8', 'review' => '1.1k Reviews', 'description' => 'After looking around, I saw that there were...'],
    ];

    public function render()
    {
        return view('livewire.partials.books.book-details', [
            'books' => [
                ['title' => 'Sakamoto Days', 'author' => 'Sopheak Sey', 'tag' => 'Romance', 'status' => 'UP', 'total_ep' => '17'],
            ]
        ]);
    }
}
