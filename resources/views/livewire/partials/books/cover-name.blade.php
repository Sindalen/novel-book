<section>
    <div class="mt-5">
        <div class="px-1">
            <h2 class="text-base md:text-lg font-bold mb-2 flex items-center gap-2 text-gray-800 dark:text-gray-100">
                <span class="text-yellow-500">🌟</span> Must Reads
            </h2>

            <div class="relative">
                <div class=" overflow-x-auto pb-4 scrollbar-hide flex space-x-4 sm:space-x-6 max-sm:grid max-sm:grid-cols-3 max-sm:gap-3 max-sm:pt-3 max-sm:pb-3" style="-ms-overflow-style: none; scrollbar-width: none;">
                    @foreach ($books as $book)
                        <div class="flex-shrink-0 w-32 sm:w-40 lg:w-44 space-y-3 max-sm:w-full">
                            <div class="w-full aspect-[3/4] rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow">
                                <img src="{{ asset('image/home/logo.jpg') }}" alt="BookCover" class="w-full h-full object-cover"/>
                            </div>

                            <div class="px-1 text-center">
                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-white truncate" title="{{ $book['title'] }}">{{ $book['title'] }}</h3>
                                <p class="text-xs text-gray-500 line-clamp-2">
                                    {{ $book['title'] }}
                                </p>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 truncate" title="{{ $book['author'] }}">{{ $book['author'] }}</p>
                                <div class="mt-1">
                                    <span class="inline-block text-xs px-4 py-1 rounded-lg bg-blue-600 text-white">{{ $book['tag'] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    {{-- <div class="mt-5">
        <div class="px-1">
            <h2 class="text-base md:text-lg font-bold mb-2 flex items-center gap-2 text-gray-800 dark:text-gray-100">
                <span class="text-yellow-500">🌟</span> Must Reads
            </h2>

            <div class="relative">
                <div class=" overflow-x-auto pb-4 scrollbar-hide flex space-x-4 sm:space-x-6 max-sm:grid max-sm:grid-cols-3 max-sm:gap-3 max-sm:pt-3 max-sm:pb-3" style="-ms-overflow-style: none; scrollbar-width: none;">
                    @foreach ($books as $book)
                        <div class="flex-shrink-0 w-32 sm:w-40 lg:w-44 space-y-3 max-sm:w-full">
                            <div class="w-full aspect-[3/4] rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow">
                                <img src="{{ asset('image/home/logo.jpg') }}" alt="BookCover" class="w-full h-full object-cover"/>
                            </div>

                            <div class="px-1 text-center">
                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-white truncate" title="{{ $book['title'] }}">{{ $book['title'] }}</h3>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 truncate" title="{{ $book['author'] }}">{{ $book['author'] }}</p>
                                <div class="mt-1">
                                    <span class="inline-block text-xs px-4 py-1 rounded-lg bg-blue-600 text-white">{{ $book['tag'] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div> --}}
</section>