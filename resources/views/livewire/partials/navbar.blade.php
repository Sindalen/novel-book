<div>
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
</div>
