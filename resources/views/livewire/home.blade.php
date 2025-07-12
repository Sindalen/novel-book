<div class="min-h-screen flex flex-col gap-4">
    <!-- Header -->
    <header class="flex items-center px-1 py-3 relative">
        <!-- Centered Logo -->
        <div class="flex-1 flex justify-center">
            <div class="w-16 h-16 flex items-center justify-center rounded-full text-sm">
                <img src="{{ asset('image/home/logo.svg') }}" alt="NICC Logo" class="w-28 h-28 object-contain" />
            </div>
        </div>

        <!-- Icons: Search & Notification -->
        <div class="absolute right-8 flex items-center gap-3">
            <button class="w-6 h-6 bg-[#0F0F0F] dark:bg-white text-white dark:text-black rounded-full flex items-center justify-center">
                <x-heroicon-s-magnifying-glass class="w-4 h-4" />
            </button>
            <button class=" text-black dark:text-white rounded-full flex items-center justify-center">
                <x-heroicon-s-bell class="w-7 h-7" />
            </button>
        </div>
    </header>


    <!-- Slide -->
    <div class="px-1">
        <div class="bg-black dark:bg-neutral-800 justify-center lg:h-80 h-60 max-[500px]:h-40 rounded-xl w-full">
            <div class="flex justify-center items-end h-full pb-6">
                @for($i=0; $i<6; $i++)
                    <div class="w-2.5 h-2.5 mx-2 dark:bg-white bg-black border border-gray-300 rounded-full"></div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Horizontal Round Menu -->
    <div class="flex items-center justify-between px-1 mt-6 overflow-x-auto scrollbar-hide gap-6 max-[375px]:gap-2 md:gap-10 max-w-xl mx-auto">
        @for ($i = 0; $i < 5; $i++)
            <div class="sm:w-14 sm:h-14 w-12 h-12 bg-black dark:bg-white rounded-full shrink-0"></div>
        @endfor
    </div>

    <!-- Spotlight Section -->
    <div class="px-1">
        <h2 class="text-base font-semibold mb-2">Alpha Spotlight</h2>
        <div class="grid grid-cols-3 gap-4 max-[425px]:gap-3">
            @foreach ($spotlights as $index => $banner)
                <div class="{{ $index === 0 ? 'col-span-2' : 'col-span-1' }} bg-black dark:bg-neutral-800 text-white flex justify-center items-center rounded-xl px-1 h-30 text-center text-[14px] md:text-[16px]">
                    {{ $banner['title'] }}
                </div>
            @endforeach
        </div>
    </div>

    @livewire('partials.books.cover-name')

    <!-- Spacer -->
    <div class="h-24"></div>

    <!-- Bottom Navigation -->
</div>
