<header class="py-4 md:py-8 px-10">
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
