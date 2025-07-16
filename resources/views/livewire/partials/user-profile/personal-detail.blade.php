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
            <div class="flex items-center justify-between bg-white rounded-xl px-4 py-2 border border-gray-200 cursor-pointer"
                 wire:click="$set('view', 'birthday')">
                <div>
                    <p class="font-semibold">Birthday</p>
                    <p class="text-sm text-gray-500">Date of birth: 10/10/1998</p>
                </div>
                <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
            </div>

            <!-- Contact Info -->
            <div class="flex items-center justify-between bg-white rounded-xl px-4 py-2 border border-gray-200 cursor-pointer"
                 wire:click="$set('view', 'contact')">
                <div>
                    <p class="font-semibold">Contact info</p>
                    <p class="text-sm text-gray-500">Xiaonai@gmail.com<br>0166666777</p>
                </div>
                <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
            </div>
        </div>
    
    {{-- Name and Username View --}}
    @elseif ($view === 'name')
        @livewire('components.header-page', ['title' => 'Name and Username'], key('header-name'))

        <div x-data="{ showNameSettings: false, showUsernameSettings: false }" class="flex flex-col">
            <div class="space-y-3">
                <!-- Name Row (Clickable) -->
                <div @click="showNameSettings = true" class="flex items-center justify-between bg-white rounded-xl px-4 py-2 border border-gray-200 cursor-pointer">
                    <div>
                        <p class="font-semibold">Name</p>
                        <p class="text-sm text-gray-500">Xiao Nai</p>
                    </div>
                    <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
                </div>

                <!-- Username Row (Clickable) -->
                <div @click="showUsernameSettings = true" class="flex items-center justify-between bg-white rounded-xl px-4 py-2 border border-gray-200 cursor-pointer">
                    <div>
                        <p class="font-semibold">Username</p>
                        <p class="text-sm text-gray-500">Xiaonai1213</p>
                    </div>
                    <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
                </div>
            </div>

            <!-- Name Settings -->
            <div x-show="showNameSettings" x-transition.opacity @click.away="showNameSettings = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl border border-gray-200 dark:border-gray-700 w-full max-w-md space-y-4">
                    <div class="flex items-center space-x-3">
                        <p class="font-semibold text-lg text-black dark:text-white">Edit Your Name</p>
                    </div>

                    <input type="text" value="Xiao Nai" class="w-full bg-transparent border-0 border-b-2 border-black dark:border-white focus:outline-none text-black dark:text-white placeholder-gray-400" />

                    <p class="text-sm text-yellow-600 flex sm:items-center items-start space-x-1">
                        <span>⚠️</span>
                        <span>Name changes are allowed just once every 7 days. Make it count!</span>
                    </p>

                    <div class="flex justify-end space-x-8 pt-2">
                        <button @click="showNameSettings = false" class="text-sky-500 font-medium">Cancel</button>
                        <button class="text-sky-500 font-medium">Save</button>
                    </div>
                </div>
            </div>

            <!-- Username Settings -->
            <div x-show="showUsernameSettings" x-transition.opacity @click.away="showUsernameSettings = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl border border-gray-200 dark:border-gray-700 w-full max-w-md space-y-4">
                    <p class="font-semibold text-lg text-black dark:text-white">Username</p>

                    <div class="flex items-center justify-between">
                        <span class="text-sky-600 font-semibold">@Xiaonai1213</span>
                    </div>

                    <input type="text" value="Xiaonai1213" class="w-full bg-transparent border-0 border-b-2 border-black dark:border-white focus:outline-none text-black dark:text-white placeholder-gray-400" />

                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        On Alpha, you can set a unique username (only one). It must be at least 5 characters long and can include letters (a–z), numbers (0–9), underscores (_).
                    </p>

                    <p class="text-sm text-yellow-600 flex items-start space-x-1">
                        <span>⚠️</span>
                        <span>You can change your username just once per month — so choose carefully!</span>
                    </p>

                    <div class="flex justify-end space-x-8 pt-2">
                        <button @click="showUsernameSettings = false" class="text-sky-500 font-medium">Cancel</button>
                        <button class="text-sky-500 font-medium">Save</button>
                    </div>
                </div>
            </div>
        </div>
    {{-- Birthdar  --}}
    @elseif ($view === 'birthday')
        @livewire('components.header-page', ['title' => 'Birthday'], key('header-name'))
        <div x-data="{ showBirthdaySettings: false }" class="flex flex-col">
            <div class="space-y-3">
                <!-- Birthday -->
                <div @click="showBirthdaySettings = true" class="flex items-center justify-between bg-white rounded-xl px-4 py-2 border border-gray-200 cursor-pointer">
                    <div>
                        <p class="font-semibold">Birthday</p>
                        <p class="text-sm text-gray-500">Date of birth: 10/10/1998</p>
                    </div>
                    <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
                </div>
            </div>

            <!-- Birthday Settings -->
            <div x-show="showBirthdaySettings" x-transition.opacity @click.away="showNameSettings = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                <div class="flex flex-col items-center justify-center">
                    <div class="bg-white py-4 px-6 rounded-lg border border-gray-300 w-[24rem]">
                        <div class="flex justify-between mb-6 text-gray-600 relative h-[9rem]">
                            <div class="absolute w-full left-0 pointer-events-none">
                                <div class="absolute top-[54px] w-full border-b-2 border-blue-500"></div>
                                <div class="absolute top-[102px] w-full border-b-2 border-blue-500"></div>
                            </div>

                            {{-- Day Picker --}}
                            <div class="flex-1 p-2">
                                <div 
                                    class="h-[9rem] overflow-y-auto snap-y snap-mandatory scroll-smooth"
                                    id="day-scroller"
                                    wire:ignore style="-ms-overflow-style: none; scrollbar-width: none;"
                                >
                                    @foreach($days as $day)
                                        <div 
                                            class="h-12 flex items-center justify-center snap-center cursor-pointer transition
                                                {{ $selectedDay == $day ? 'text-black' : 'text-gray-600' }}"
                                            wire:click="updateDate('day', {{ $day }})"
                                        >
                                            {{ $day }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Month Picker --}}
                            <div class="flex-1 p-2">
                                <div 
                                    class="h-[9rem] overflow-y-auto snap-y snap-mandatory scroll-smooth"
                                    id="month-scroller"
                                    wire:ignore style="-ms-overflow-style: none; scrollbar-width: none;"
                                >
                                    @foreach($months as $month)
                                        <div 
                                            class="h-12 flex items-center justify-center snap-center cursor-pointer transition
                                                {{ $selectedMonth == $month ? 'text-black' : 'text-gray-600' }}"
                                            wire:click="updateDate('month', '{{ $month }}')"
                                        >
                                            {{ $month }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Year Picker --}}
                            <div class="flex-1 p-2">
                                <div 
                                    class="h-[9rem] overflow-y-auto snap-y snap-mandatory scroll-smooth"
                                    id="year-scroller"
                                    wire:ignore style="-ms-overflow-style: none; scrollbar-width: none;"
                                >
                                    @foreach($years as $year)
                                        <div 
                                            class="h-12 flex items-center justify-center snap-center cursor-pointer transition
                                                {{ $selectedYear == $year ? 'text-black' : 'text-gray-600' }}"
                                            wire:click="updateDate('year', {{ $year }})"
                                        >
                                            {{ $year }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end space-x-8 py-2">
                            <button @click="showBirthdaySettings = false" class="text-sky-500 font-medium">Cancel</button>
                            <button class="text-sky-500 font-medium">Save</button>
                        </div>
                    </div>
                </div>
            </div>

            @push('scripts')
                <script>
                document.addEventListener('livewire:load', function() {
                    // Initialize scroll behavior for each picker
                    const initScroller = (elementId, selectedIndex) => {
                        const scroller = document.getElementById(elementId);
                        const items = scroller.querySelectorAll('div');
                        const itemHeight = items[0]?.offsetHeight || 40;
                        
                        // Scroll to selected item
                        if (selectedIndex >= 0) {
                            scroller.scrollTop = selectedIndex * itemHeight;
                        }
                        
                        // Snap scroll behavior
                        scroller.addEventListener('scroll', () => {
                            const scrollPosition = scroller.scrollTop;
                            const closestItemIndex = Math.round(scrollPosition / itemHeight);
                            scroller.scrollTop = closestItemIndex * itemHeight;
                        });
                    };

                    // Initialize each scroller
                    initScroller('day-scroller', {{ array_search($selectedDay, $days) }});
                    initScroller('month-scroller', {{ array_search($selectedMonth, $months) }});
                    initScroller('year-scroller', {{ array_search($selectedYear, $years) }});
                });
                </script>
            @endpush
        </div>
    
    @elseif ($view === 'contact')
        @livewire('components.header-page', ['title' => 'Contact information'], key('header-name'))

        <div x-data="{ showContactSettings: false }" class="flex flex-col">
            <div class="space-y-2">
                <h2 class="font-semibold text-sm md:text-base">Contact info</h2>
                <p class="text-xs md:text-sm">Update your mobile numbers and emails regularly so your contact details stay accurate and current.</p>
            </div>
            <div class="border border-gray-300 rounded-2xl divide-y divide-gray-300 mt-6">
                <!-- Name Row (Clickable) -->
                <div class="flex items-center justify-between p-4 ">
                    <div>
                        <p class="font-semibold flex items-center">
                            <x-heroicon-o-envelope class="w-6 h-6 mr-1.5"/>
                            Xiaonai@gmail.com
                        </p>
                    </div>
                    <div class="flex justify-end items-center space-x-8">
                        <button @click="showUsernameSettings = false" class="text-red-500 border border-red-500 px-6 py-[2px] rounded-full font-medium">Delete</button>
                    </div>
                </div>

                <!-- Username Row (Clickable) -->
                <div class="flex items-center justify-between p-4 ">
                    <div>
                        <p class="font-semibold flex items-center">
                            <x-heroicon-o-phone class="w-6 h-6 mr-1.5"/>
                            016666777
                        </p>
                    </div>
                    <div class="flex justify-end items-center space-x-8">
                        <button @click="showUsernameSettings = false" class="text-red-500 border border-red-500 px-6 py-[2px] rounded-full font-medium">Delete</button>
                    </div>
                </div>
                <div @click="showContactSettings = true" class="flex items-center justify-between p-4 cursor-pointer">
                    <p class="text-cyan-600 font-medium">Add new contact</p>                    
                </div>
            </div>
            <div x-show="showContactSettings" x-transition.opacity @click.away="showContactSettings = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                <div class="w-full bg-white p-6 rounded-md max-w-md space-y-4">
                    <!-- Contact Options -->
                    <div class="space-y-3">
                        <!-- First Contact Option -->
                        <div class="w-full cursor-pointer">
                            <div @click="showContactSettings = false" class="flex bg-white border border-gray-300 rounded-2xl items-center justify-between px-6 py-4 w-full">
                                <p class="text-gray-800 font-medium">Add new contact</p>                    
                            </div>
                        </div>

                        <!-- Second Contact Option -->
                        <div class="w-full cursor-pointer">
                            <div @click="showContactSettings = false" class="flex bg-white border border-gray-300 rounded-2xl items-center justify-between px-6 py-4 w-full">
                                <p class="text-gray-800 font-medium">Add existing contact</p>                    
                            </div>
                        </div>
                    </div>

                    <!-- Cancel Button -->
                    <div class="flex justify-end">
                        <button @click="showContactSettings = false" class="text-sky-500 font-medium px-4">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
