<div class="justify-center flex-col p-4 space-y-4 flex w-full md:w-[45rem] md:mx-auto">
    {{-- Main View --}}
    @if ($view === 'main')
        @livewire('components.header-page', ['title' => 'Personal details'], key('header-main'))

        <div class="space-y-3">
            <!-- Name and Username -->
            <div class="flex items-center justify-between bg-white rounded-xl px-4 py-2 border border-gray-200 cursor-pointer"
                 wire:click="$set('view', 'name')">
                <div>
                    <p class="font-semibold">Name and Username</p>
                    <p class="text-sm text-gray-500">Xiao Nai</p>
                </div>
                <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
            </div>

            <!-- Birthday -->
            <div class="flex items-center justify-between bg-white rounded-xl px-4 py-2 border border-gray-200">
                <div>
                    <p class="font-semibold">Birthday</p>
                    <p class="text-sm text-gray-500">Date of birth: 10/10/1998</p>
                </div>
                <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
            </div>

            <!-- Contact Info -->
            <div class="flex items-center justify-between bg-white rounded-xl px-4 py-2 border border-gray-200">
                <div>
                    <p class="font-semibold">Contact info</p>
                    <p class="text-sm text-gray-500">Xiaonai@gmail.com<br>0166666777</p>
                </div>
                <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
            </div>
        </div>
    
    {{-- Sub View --}}
    @elseif ($view === 'name')
        @livewire('components.header-page', ['title' => 'Name and Username'], key('header-name'))

        <div class="flex flex-col space-y-10">
            <div class="space-y-3">
                <div class="flex items-center justify-between bg-white rounded-xl px-4 py-2 border border-gray-200 cursor-pointer">
                    <div>
                        <p class="font-semibold">Name</p>
                        <p class="text-sm text-gray-500">Xiao Nai</p>
                    </div>
                    <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
                </div>

                <div class="flex items-center justify-between bg-white rounded-xl px-4 py-2 border border-gray-200">
                    <div>
                        <p class="font-semibold">Username</p>
                        <p class="text-sm text-gray-500">Xiaonai1213</p>
                    </div>
                    <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
                </div>
            </div>
            <div class="bg-white dark:bg-neutral-900 p-4 rounded-xl border border-gray-200 dark:border-gray-700 relative space-y-4">
                <!-- Title -->
                <div class="flex items-center space-x-3">
                    <p class="font-semibold text-lg text-black dark:text-white">Edit Your Name</p>
                </div>

                <input type="text" value="" class="w-full bg-transparent border-0 border-b-2 border-black dark:border-white focus:outline-none text-black dark:text-white placeholder-gray-400" />

                <p class="text-sm text-yellow-600 flex sm:items-center items-start space-x-1">
                    <span>⚠️</span>
                    <span>Name changes are allowed just once every 7 days make it count!</span>
                </p>

                <!-- Buttons -->
                <div class="flex justify-end space-x-8 pt-2">
                    <button class="text-sky-500 font-medium">Cancel</button>
                    <button class="text-sky-500 font-medium">Save</button>
                </div>
            </div>
            <div class="bg-white dark:bg-neutral-900 p-4 rounded-xl border border-gray-200 dark:border-gray-700 relative space-y-4">
                <!-- Title -->
                <p class="font-semibold text-lg text-black dark:text-white">Username</p>

                
                <div class="flex items-center justify-between">
                    <span class="text-sky-600 font-semibold">@username</span>
                </div>

                
                <input type="text" value="" class="w-full bg-transparent border-0 border-b-2 border-black dark:border-white focus:outline-none text-black dark:text-white placeholder-gray-400" />

                
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    On Alpha, you can set a unique username (only one). It must be at least 5 characters long and can include letters (a–z), numbers (0–9), underscores (_).
                </p>

                
                <p class="text-sm text-yellow-600 flex sm:items-center items-start space-x-1">
                    <span>⚠️</span>
                    <span>You can change your username just once per month — so choose carefully!</span>
                </p>

                
                <div class="flex justify-end space-x-8 pt-2">
                    <button class="text-sky-500 font-medium">Cancel</button>
                    <button class="text-sky-500 font-medium">Save</button>
                </div>
            </div>
        </div>
    @endif

</div>
