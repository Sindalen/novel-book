<div class="min-h-screen flex flex-col gap-4 max-sm:mx-3">
    <!-- Header -->
    @livewire('partials.navbar')


    <!-- Slide -->
    <div class="px-1">
        <div class="bg-black dark:bg-neutral-800 justify-center lg:h-80 h-60 max-[500px]:h-40 rounded-xl w-full">
            <div class="flex justify-center items-end h-full pb-6">
                @for($i=0; $i<6; $i++)
                    <div class="w-2.5 h-2.5 mx-2 bg-white border border-gray-300 rounded-full"></div>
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
                <div class="{{ $index === 0 ? 'col-span-2' : 'col-span-1' }} bg-black dark:bg-neutral-800 text-white flex justify-center items-center rounded-xl px-1 h-[7.5rem] text-center text-[14px] md:text-[16px]">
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
