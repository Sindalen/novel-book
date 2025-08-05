<section>
    {{-- Most Read  --}}
    <div class="mt-5">
        <div class="px-1">
            <h2 class="text-base md:text-lg font-bold text-gray-800 dark:text-gray-100">
               @livewire('partials.books.header-book', [ 'icon' => 'heroicon-s-star', 'title' => 'Most Reads' ], key('header-name'))
            </h2>

            <div class="relative ">
                <div class=" overflow-x-auto pb-4 max-sm:gap-y-8 scrollbar-hide flex sm:space-x-6 max-sm:grid max-sm:grid-cols-3 max-sm:gap-3 max-sm:pt-3 max-sm:pb-3" style="-ms-overflow-style: none; scrollbar-width: none;">
                    @foreach ($books as $book)
                    <a href="{{ route('book-details') }}">
                        <div class="flex-shrink-0 w-32 sm:w-40 lg:w-44 space-y-3 max-sm:w-full">
                            <div class="w-full aspect-[3/4] rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow">
                                <img src="{{ asset('image/book/book1.avif') }}" alt="BookCover" class="w-full h-full object-cover"/>
                            </div>

                            <div class="px-1 text-center">
                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-white truncate" title="{{ $book['title'] }}">{{ $book['title'] }}</h3>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 truncate" title="{{ $book['author'] }}">{{ $book['author'] }}</p>
                                <div class="mt-1">
                                    <span class="inline-block text-xs px-4 py-1 rounded-full bg-blue text-white">{{ $book['tag'] }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Trending  --}}
    <div class="mt-5">
        <div class="px-1">
            <h2 class="text-base md:text-lg font-bold mb-2 text-gray-800 dark:text-gray-100">
                @livewire('partials.books.header-book', [ 'icon' => 'heroicon-s-fire', 'title' => 'Trending Now' ], key('header-name'))
            </h2>
            <div class="flex flex-col pb-4">
                <div class="flex space-x-3 overflow-x-auto ">
                    @foreach($genres as $genre)
                        <button
                            wire:click="selectGenre('{{ $genre }}')"
                            class="px-3 py-1 rounded-full text-[12px] sm:text-[14px] 
                                {{ $selectedGenre === $genre ? 'bg-black text-white' : 'bg-white text-black border border-gray-300' }}">
                            {{ $genre }}
                        </button>
                    @endforeach
                </div>
                <div class="text-[12px] pt-2 ">
                    <button class=" text-gray-700 dark:text-white px-5 py-1 flex flex-row rounded-xl text-center justify-center">
                        <span class="flex items-center gap-1">
                            Sort by
                        <x-heroicon-s-chevron-down class="text-gray-600 dark:text-white w-4 h-4"/>
                        </span>
                    </button>
                </div>
            </div>

            <div class="relative ">
                <div class=" overflow-x-auto pb-4 max-sm:gap-y-8 scrollbar-hide flex sm:space-x-6 max-sm:grid max-sm:grid-cols-3 max-sm:gap-3 max-sm:pt-3 max-sm:pb-3" style="-ms-overflow-style: none; scrollbar-width: none;">
                    @foreach ($books as $book)
                        <div class="flex-shrink-0 w-32 sm:w-40 lg:w-44 space-y-3 max-sm:w-full">
                            <div class="w-full aspect-[3/4] rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow">
                                <img src="{{ asset('image/book/book2.avif') }}" alt="BookCover" class="w-full h-full object-cover"/>
                            </div>

                            <div class="px-1 text-center space-y-2">
                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-white truncate" title="{{ $book['title'] }}">{{ $book['title'] }}</h3>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 gap-4 flex">
                                    <span class="flex items-center gap-1">
                                        <x-heroicon-s-heart class="text-red-500 w-4 h-4"/> 
                                        100k
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <x-heroicon-s-chat-bubble-left-ellipsis class="text-gray-600 dark:text-white w-4 h-4"/>
                                        20k
                                    </span>
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Update  --}}
    <div class="mt-5 px-1">
        <h2 class="text-base md:text-lg font-bold mb-2 text-gray-800 dark:text-gray-100">
            @livewire('partials.books.header-book', [ 'icon' => 'heroicon-s-sparkles', 'title' => 'Update today' ], key('header-name'))
        </h2>
        <div class="space-y-6">
            <!-- Book Header -->
            <div class="flex gap-4 flex-col sm:flex-row">
                <div class="flex-shrink-0 max-sm:mx-6 sm:w-32 lg:w-38 h-40 space-y-3 sm:aspect-[3/4] rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow relative text-white flex items-center justify-center text-3xl font-bold">
                    <img src="{{ asset('image/book/book1.avif') }}" alt="BookCover" class="sm:w-full sm:h-full object-cover"/>
                </div>

                <div class="max-sm:mx-3">
                    <div class="flex items-center">
                        <h1 class="text-lg font-bold text-gray-800 dark:text-white">Name book</h1>
                    </div>
                    <p class="text-gray-800 dark:text-dark-dark_text text-sm font-semibold">Author Name</p>
                    <p class="text-xs text-gray-600 dark:text-gray-300 gap-4 flex pt-1">
                        <span class="flex items-center gap-1 text-blue">
                            <x-heroicon-s-eye class=" w-4 h-4 text-dark-dark_text"/> 
                            100k
                        </span>
                        <span class="flex items-center gap-1 text-gray-800 dark:text-dark-dark_text">
                            <x-heroicon-s-heart class="text-red-500 w-4 h-4"/> 
                            100k
                        </span>
                        <span class="flex items-center gap-1 text-blue">
                            <x-heroicon-s-bars-3 class=" w-4 h-4 text-dark-dark_text"/>
                            Ep{{ $book['total_ep'] }}
                        </span>
                    </p>

                    <!-- Tags -->
                    <div class="flex gap-2 flex-wrap pt-2">
                        @foreach(['Romance', 'Comedy', 'Fantasy', 'Action'] as $tag)
                            <span class="bg-gray-300 px-2  py-0.5 rounded-lg text-[10px] text-gray-500">{{ $tag }}</span>
                        @endforeach
                    </div>

                    <p class="text-xs md:text-sm text-gray-800 dark:text-dark-dark_text pt-1 line-clamp-3">
                        ka is the only survivor of a genocide of humans by demons summoned from another universe and sent
                        to wipe out life on his planet through a portal. During the destruction, Ika is the only survivor of a
                        genocide of humans by demons summoned from another univer to wipe out life on his planet through a portal. During the destruction, Ika is the only survivor of a
                        genocide of humans by demons summoned from another univer
                    </p>
                </div>
            </div>

            <!-- Book Cards -->
            <div class="relative">
                <div class="overflow-x-auto pb-4 max-sm:gap-y-8 scrollbar-hide flex sm:space-x-6 max-sm:grid max-sm:grid-cols-3 max-sm:gap-3 max-sm:pt-3 max-sm:pb-3" style="-ms-overflow-style: none; scrollbar-width: none;">
                    @foreach ($books as $book)
                        <div class="flex-shrink-0 w-28 sm:w-36 lg:w-40 space-y-3 max-sm:w-full">
                            <div class="w-full aspect-[3/4] rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow relative text-white flex items-center justify-center text-3xl font-bold">
                                    <img src="{{ asset('image/book/book2.avif') }}" alt="BookCover" class="w-full h-full object-cover"/>
                                @if ($book['status'] === 'New')
                                    <div class="absolute top-0 right-0 bg-red-600 text-white text-center w-[2.3rem] py-1 text-xs rounded-bl-lg">New</div>
                                @elseif ($book['status'] === 'UP')
                                    <div class="absolute top-0 right-0 bg-yellow-400 text-black text-center w-[2.3rem] py-1 text-xs rounded-bl-lg">UP</div>
                                @elseif ($book['status'] === 'End')
                                    <div class="absolute top-0 right-0 bg-green-500 text-black text-center w-[2.3rem] py-1 text-xs rounded-bl-lg">End</div>
                                @endif
                            </div>
                            <div class="px-1 text-center space-y-2">
                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-white truncate" title="{{ $book['title'] }}">{{ $book['title'] }}</h3>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 gap-4 flex">
                                    <span class="flex items-center gap-1">
                                        <x-heroicon-s-eye class="text-gray-600 dark:text-white w-4 h-4"/> 
                                        100k
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <x-heroicon-s-bars-3 class="text-gray-600 dark:text-white w-4 h-4"/>
                                        Ep{{ $book['total_ep'] }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Editor's Picks -->
            <div class="">
                <div class="flex items-center gap-2 mb-4">
                    <x-heroicon-s-sparkles class="text-gray-600 dark:text-white w-4 h-4"/>
                    <h2 class="font-bold text-lg">Editor’s Weekly Picks</h2>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <button class="bg-black dark:bg-dark-dark_box text-white py-3 rounded-lg font-semibold h-32 text-center text-base md:text-lg">X banner by Admin</button>
                    <button class="bg-black dark:bg-dark-dark_box text-white py-3 rounded-lg font-semibold h-32 text-center text-base md:text-lg">X banner by Admin</button>
                </div>

                <div class="flex justify-center mt-4 space-x-2">
                    <div class="w-3 h-3 bg-black rounded-full"></div>
                    <div class="w-3 h-3 bg-blue rounded-full"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Top Novel  --}}
    <div class="mt-5">
        <h2 class="text-base md:text-lg font-bold text-gray-800 dark:text-gray-100">
            @livewire('partials.books.header-book', [ 'icon' => 'heroicon-s-star', 'title' => 'Top Novel' ], key('header-name'))
        </h2>
        <div class="max-w-5xl mx-auto p-4 space-y-6">

            <div class="flex gap-2 flex-wrap">
                @foreach($genres as $genre)
                    <button
                        wire:click="selectGenre('{{ $genre }}')"
                        class="px-3 py-1 rounded-full text-[12px] sm:text-[14px] transition
                            {{ $selectedGenre === $genre ? 'bg-black text-white' : 'bg-white text-black border border-gray-300' }}">
                        {{ $genre }}
                    </button>
                @endforeach
            </div>

            <div class="space-y-6 overflow-x-auto">
                @foreach($novels as $novel)
                    <div class="flex items-center gap-4">
                        <!-- Rank Medal -->
                        <div class="w-20 shrink-0">
                            @switch($novel['rank'])
                                @case(1)
                                    <img src="{{ asset('image/medals/gold.jpg')}}" class="w-20 h-20" alt="1st" />
                                    @break
                                @case(2)
                                    <img src="{{ asset('image/medals/silver.jpg')}}" class="w-20 h-20" alt="2nd" />
                                    @break
                                @case(3)
                                    <img src="{{ asset('image/medals/bronze.jpg')}}" class="w-20 h-20" alt="3rd" />
                                    @break
                                @default
                                    <div class="w-12 h-12 flex items-center justify-center text-lg font-bold">{{ $novel['rank'] }}</div>
                            @endswitch
                        </div>

                        <!-- Book Card -->
                        <div class="flex gap-4">
                            <!-- Cover -->
                            <div class="flex-shrink-0 max-sm:mx-6 w-28 sm:w-32 lg:w-38 h-40 space-y-3 sm:aspect-[3/4] rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow relative text-white flex items-center justify-center text-3xl font-bold">
                                <img src="{{ asset('image/book/book1.avif') }}" alt="BookCover" class="sm:w-full sm:h-full object-cover"/>
                            </div>

                            <!-- Info -->
                            <div class="max-sm:mx-3">
                                <div class="flex items-center">
                                    <h1 class="text-lg font-bold text-gray-800 dark:text-white">{{ $novel['title'] }}</h1>
                                </div>
                                <p class="text-gray-800 dark:text-dark-dark_text font-semibold text-base">{{ $novel['author'] }}</p>
                                <p class="text-[14px] text-gray-600 dark:text-gray-300 gap-4 pt-1 flex">
                                    <span class="flex items-center gap-1 text-blue">
                                        <x-heroicon-s-eye class=" w-4 h-4 text-dark-dark_text"/> 
                                        {{ $novel['views'] }}
                                    </span>
                                    <span class="flex items-center gap-1 text-gray-800 dark:text-dark-dark_text">
                                        <x-heroicon-s-heart class="text-red-500 w-4 h-4"/> 
                                        {{ $novel['likes'] }}
                                    </span>
                                </p>
                                <p class="text-xs md:text-sm text-gray-800 dark:text-dark-dark_text pt-1 line-clamp-3">
                                    {{ $novel['description'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Might Like  --}}
    <div class="mt-5">
        <div class="px-1">
            <h2 class="text-base md:text-lg font-bold mb-2 text-gray-800 dark:text-gray-100">
                @livewire('partials.books.header-book', [ 'icon' => 'heroicon-s-fire', 'title' => 'You Might Like' ], key('header-name'))
            </h2>

            <div class="relative ">
                <div class=" overflow-x-auto pb-4 max-sm:gap-y-8 scrollbar-hide flex sm:space-x-6 max-sm:grid max-sm:grid-cols-3 max-sm:gap-3 max-sm:pt-3 max-sm:pb-3" style="-ms-overflow-style: none; scrollbar-width: none;">
                    @foreach ($books as $book)
                        <div class="flex-shrink-0 w-28 sm:w-36 lg:w-40 space-y-3 max-sm:w-full">
                            <div class="w-full aspect-[3/4] rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow">
                                <img src="{{ asset('image/book/book2.avif') }}" alt="BookCover" class="w-full h-full object-cover"/>
                            </div>

                            <div class="px-1 text-center space-y-2">
                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-white truncate" title="{{ $book['title'] }}">{{ $book['title'] }}</h3>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 gap-4 flex">
                                    <span class="flex items-center gap-1">
                                        <x-heroicon-s-heart class="text-red-500 w-4 h-4"/> 
                                        100k
                                    </span>
                                    <span class="flex items-center text-blue gap-1">
                                        <x-heroicon-s-bars-3 class="text-gray-600 dark:text-white w-4 h-4"/>
                                        Ep{{ $book['total_ep'] }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <!-- Event -->
            <div class="mt-5">
                <div class="flex items-center gap-2 mb-4">
                    <x-heroicon-s-sparkles class="text-gray-600 dark:text-white w-4 h-4"/>
                    <h2 class="font-bold text-lg">Event & Perks Hub</h2>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <button class="bg-black dark:bg-dark-dark_box text-white py-3 rounded-lg font-semibold h-32 text-center text-base md:text-lg">X banner by Admin</button>
                    <button class="bg-black dark:bg-dark-dark_box text-white py-3 rounded-lg font-semibold h-32 text-center text-base md:text-lg">X banner by Admin</button>
                </div>

                <div class="flex justify-center mt-4 space-x-2">
                    <div class="w-3 h-3 bg-black rounded-full"></div>
                    <div class="w-3 h-3 bg-blue rounded-full"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- New Arrivals  --}}
    <div class="mt-5">
        <div class="px-1">
            <h2 class="text-base md:text-lg font-bold mb-2 text-gray-800 dark:text-gray-100">
                @livewire('partials.books.header-book', [ 'icon' => 'heroicon-s-fire', 'title' => 'New Arrivals' ], key('header-name'))
            </h2>
            <div class="flex flex-col pb-4">
                <div class="flex space-x-3 text-[12px] overflow-x-auto">
                    @foreach($genres as $genre)
                        <button
                            wire:click="selectGenre('{{ $genre }}')"
                            class="px-3 py-1 rounded-full text-[12px] sm:text-[14px] transition
                                {{ $selectedGenre === $genre ? 'bg-black text-white' : 'bg-white text-black border border-gray-300' }}">
                            {{ $genre }}
                        </button>
                    @endforeach
                </div>
                <div class="text-[12px] pt-2">
                    <button class=" text-gray-700 dark:text-white px-5 py-1 flex flex-row rounded-xl text-center justify-center">
                        <span class="flex items-center gap-1">
                            Sort by
                        <x-heroicon-s-chevron-down class="text-gray-600 dark:text-white w-4 h-4"/>
                        </span>
                    </button>
                </div>
            </div>

            <div class="relative ">
                <div class=" overflow-x-auto pb-4 max-sm:gap-y-8 scrollbar-hide flex sm:space-x-6 max-sm:grid max-sm:grid-cols-3 max-sm:gap-3 max-sm:pt-3 max-sm:pb-3" style="-ms-overflow-style: none; scrollbar-width: none;">
                    @foreach ($books as $book)
                        <div class="flex-shrink-0 w-32 sm:w-40 lg:w-44 space-y-3 max-sm:w-full">
                            <div class="w-full aspect-[3/4] rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow">
                                <img src="{{ asset('image/book/book2.avif') }}" alt="BookCover" class="w-full h-full object-cover"/>
                            </div>

                            <div class="px-1 text-center space-y-2">
                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-white truncate" title="{{ $book['title'] }}">{{ $book['title'] }}</h3>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 gap-4 flex">
                                    <span class="flex items-center gap-1">
                                        <x-heroicon-s-heart class="text-red-500 w-4 h-4"/> 
                                        100k
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <x-heroicon-s-chat-bubble-left-ellipsis class="text-gray-600 dark:text-white w-4 h-4"/>
                                        20k
                                    </span>
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</section>