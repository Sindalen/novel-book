<div>
    <div class="max-w-3xl mx-auto space-y-4">
        @foreach ($books as $book)
            @livewire('partials.books.cover-detail')

            <!-- Stats -->
            @foreach($novels as $novel)
                <div class="grid grid-cols-3 text-center pl-6 pr-10">
                    <div>
                        <p class="text-xl font-bold">{{ $novel['likes'] }}</p>
                        <span class="text-gray-400 text-sm flex items-center justify-center">
                            <x-heroicon-s-heart class="w-4 h-4 mr-1"/> 
                            Like
                        </span>
                    </div>
                    <div>
                        <p class="text-xl font-bold">{{ $novel['views'] }}</p>
                        <span class="text-gray-400 text-sm flex items-center justify-center">
                            <x-heroicon-s-eye class="w-4 h-4 mr-1"/> 
                            Views
                        </span>
                    </div>
                    <div>
                        <span class="text-xl font-bold flex items-center justify-center">
                            <x-heroicon-s-star class="w-5 h-5 mr-1 text-orange-500"/> 
                            {{ $novel['total-review'] }}
                        </span>
                        <span class="text-gray-400 text-sm flex items-center justify-center">
                            {{ $novel['review'] }}
                            <x-heroicon-s-chevron-right class="w-4 h-4 mr-1"/> 
                        </span>
                    </div>
                </div>
            @endforeach
            <hr class=" border-b-8 mt-4">

            <div class="grid grid-cols-3 border-b">
                @foreach (['description', 'episode', 'comment'] as $item)
                    <button
                        wire:click="selectTab('{{ $item }}')"
                        class="relative py-2 text-sm font-medium text-center
                            {{ $tab === $item ? 'text-black' : 'text-gray-500' }}">
                        {{ ucfirst($item) }}
                        @if ($tab === $item)
                            <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-20 md:w-28 h-1 bg-red-500"></div>
                        @endif
                    </button>
                @endforeach
            </div>

            <!-- Description Tab Content -->
            @if ($tab === 'description')
                <!-- Rank -->
                <div class="bg-yellow-100 text-yellow-800 p-2 rounded flex items-center justify-between w-fit text-sm font-semibold gap-2">
                    <span>🏆 No.25</span>
                    <span>➤</span>
                </div>

                <!-- Description -->
                <p class="text-sm text-gray-700 leading-relaxed mt-2">
                    Ika is the only survivor of a genocide of humans by demons summoned from another universe...
                </p>

                <!-- Tags -->
                <div class="flex flex-wrap gap-2 mt-4">
                    @foreach (['Romance', 'Comedy', 'Fantasy', 'Action', 'BL', 'School life'] as $tag)
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-sm text-xs">
                            {{ $tag }}
                        </span>
                    @endforeach
                </div>

                <!-- Author -->
                <p class="mt-4 font-semibold">Author : <span class="text-black">Reaper Of Soul</span></p>

                <!-- Ads Placeholder -->
                <div class="bg-blue-600 text-white text-center py-4 rounded-lg mt-6">
                    Ads
                </div>
            @endif
        @endforeach
    </div>

</div>
