<div>
    <div class="max-w-3xl mx-auto ">
        @foreach ($books as $book)
            <header class="my-4 md:my-8">
                <div class="relative w-full h-48 md:h-[14rem] bg-light-box dark:bg-dark-box text-white">
                    <div class="flex items-center justify-end px-4 space-x-4">
                        <a href="/" class="absolute top-4 left-4">
                            <button type="button" class="goback py-2 ml-0 text-md rounded-md text-gray-700 dark:text-white">
                                <x-heroicon-s-chevron-left class="w-5 h-5 text-white" />
                            </button>
                        </a>
                        <div class="absolute top-4 right-4 flex items-center space-x-2">
                            <x-heroicon-o-heart class="text-white w-7 h-7" />
                            <x-heroicon-s-ellipsis-vertical
                                class="w-7 h-7 text-white cursor-pointer" 
                                @click="showSettings = true"
                            />
                        </div>
                    </div>
                    @foreach ($books as $book)
                        <div class="absolute bottom-4 left-4">
                            <h1 class="text-xl md:text-2xl font-semibold">{{ $book['title'] }}</h1>
                            <p class="text-sm md:text-base">Romance No.312</p>
                        </div>
                    @endforeach
                </div>
            </header>

            <section class="rounded-t-3xl mt-4 md:mt-12">
                <!-- Stats -->
                @foreach($novels as $novel)
                    @if ($tab === 'description')
                        <div class="bg-yellow-100 w-[90%] mx-auto text-yellow-800 py-2 px-4 rounded-full flex items-center justify-between text-sm font-semibold">
                            <span>🏆 No.25</span>
                            <span>➤</span>
                        </div>
                    @endif
                    <div class="grid grid-cols-3 text-center pl-6 pr-10 mt-4">
                        <div>
                            <p class="text-xl font-bold">{{ $novel['likes'] }}</p>
                            <span class="text-gray-400 text-sm flex items-center justify-center">
                                <x-heroicon-s-heart class="w-4 h-4 mr-1"/> 
                                Likes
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

                <div class="grid grid-cols-3 border-b max-md:mx-4">
                    @foreach (['description', 'episode', 'comment'] as $item)
                        <button
                            wire:click="selectTab('{{ $item }}')"
                            class="relative py-2 text-sm font-medium text-center
                                {{ $tab === $item ? 'dark:text-light-primary text-black' : 'text-gray-500' }}">
                            {{ ucfirst($item) }}
                            @if ($tab === $item)
                                <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-20 md:w-28 h-1 bg-red-500"></div>
                            @endif
                        </button>
                    @endforeach
                </div>

                <!-- Description -->
                @if ($tab === 'description')
                    <section class="mt-6 max-lg:mx-4">
                        
                        <p class="text-sm text-gray-700  leading-relaxed mt-2">
                            Ika is the only survivor of a genocide of humans by demons summoned from another universe...
                        </p>

                        <div class="flex flex-wrap gap-2 mt-4">
                            @foreach (['Romance', 'Comedy', 'Fantasy', 'Action', 'BL', 'School life'] as $tag)
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-sm text-xs">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>

                        <p class="mt-4 font-semibold">Author : <span class="text-black">Reaper Of Soul</span></p>

                        <div class="bg-light-box dark:bg-dark-box text-white text-center py-4 rounded-lg mt-6">
                            Ads
                        </div>
                    </section>
                @endif
            </section>
        @endforeach
    </div>

</div>
