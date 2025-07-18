<main class=" max-sm:pb-24 ">
    <div x-data="{ showSettings: false }" class="space-y-6 px-4">
        <div class="flex max-w-5xl mx-auto px-2 py-2 my-8 justify-end relative">
            {{-- Header --}}
            <div class="flex items-center justify-end px-4 space-x-4">
                <img src="{{ asset('image/icom_profile/write.png') }}" alt="" class="w-6 h-6 inline-block text-white dark:text-white">
                <x-heroicon-s-cog-8-tooth 
                    class="w-7 h-7 text-black dark:text-white cursor-pointer" 
                    @click="showSettings = true"
                />
            </div>

            <!-- Settings Popup Modal -->
            <div x-show="showSettings" x-transition.opacity
                class="fixed inset-0 z-50" @click.away="showSettings = false">
                
                <!-- Overlay -->
                <div class="absolute inset-0"></div>
                
                <!-- Modal Container -->
                <div class="absolute inset-0 flex justify-center">
                    <div class="relative w-full max-w-[60rem] mx-auto">
                        <div class="flex justify-end">
                            <div class="bg-white dark:bg-dark-box relative max-w-[17rem] w-full md:h-[17rem] h-[15rem] mt-[72px] md:mt-[6rem] p-4 md:px-4 border-[1.5px] border-gray-200 rounded-2xl" @click.stop>
                                
                                <!-- Close Button -->
                                <button @click="showSettings = false" 
                                        class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>

                                <!-- Settings Content -->
                                <div class="w-full">
                                    <div class="flex justify-between items-center mb-3 ">
                                        <h2 class="text-xl ms:text-2xl font-bold text-gray-800 dark:text-white">Settings</h2>
                                    </div>
                                    
                                    <div class="space-y-3">
                                        @livewire('components.list-menu', ['type' => 'setting'], key('setting-menu'))
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Profile Card -->
            <div class="">
                <div class="bg-light-box dark:bg-dark-box p-2 md:p-4 rounded-xl">
                    <div class="flex justify-between items-center mb-3">
                        <div class="flex items-center space-x-3 text-white ">
                            <div class="w-14 h-14 flex items-center justify-center text-sm">
                                <img src="{{ asset('image/home/logo.jpg') }}" alt="BookCover" class="w-full h-full rounded-full object-cover"/>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-800 dark:text-white">Full Name</div>
                                <div class="text-sm text-gray-700 dark:text-white">@Username</div>
                            </div>
                        </div>
                        <div class="bg-white dark:bg-dark-dark_box text-black dark:text-white font-semibold md:px-4 md:py-1.5 px-3 py-1 rounded-full flex items-center space-x-1 text-[16px] shadow">
                            <x-heroicon-s-calendar-date-range class="w-5 md:w-6 h-5 md:h-6" />
                            <span >2 Day</span>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="flex flex-row items-center mb-4 justify-between space-x-4">
                        <h1 class="bg-black dark:bg-dark-dark_box text-white dark:text-white px-5 py-1 flex flex-row rounded-xl font-semibold w-[7rem] text-center justify-center">Lv 01</h1>
                        <div class="w-[85%] h-1.5 bg-white dark:bg-dark-dark_box rounded-full"></div>
                    </div>

                    <!-- Currency -->
                    <div class="grid grid-cols-4 gap-3 text-center">
                        <div>
                            <div class="text-lg font-bold">200</div>
                            <img src="{{ asset('image/icom_profile/diamond.png') }}" alt="" class="w-6 h-6 inline-block">
                            <div class="text-xs text-gray-700 dark:text-white">Diamond</div>
                        </div>
                        <div>
                            <div class="text-lg font-bold">1000</div>
                            <img src="{{ asset('image/icom_profile/coins.png') }}" alt="" class="w-6 h-6 inline-block">
                            <div class="text-xs text-gray-700 dark:text-white">Coins</div>
                        </div>
                        <div>
                            <div class="text-lg font-bold">20000</div>
                            <img src="{{ asset('image/icom_profile/crystal.png') }}" alt="" class="w-6 h-6 inline-block">
                            <div class="text-xs text-gray-700 dark:text-white">Gem</div>
                        </div>
                        <div>
                            <div class="text-lg font-bold">10</div>
                            <img src="{{ asset('image/icom_profile/voucher.png') }}" alt="" class="w-6 h-6 inline-block">
                            <div class="text-xs text-gray-700 dark:text-white">Story Voucher</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="space-y-5">
                <button class="w-full bg-black dark:bg-dark-dark_box text-white h-[7.5rem] md:h-[10rem] text-center text-xl md:text-2xl rounded-lg font-bold">Premium Reader</button>
                <div class="grid grid-cols-2 gap-4">
                    <button class="bg-black dark:bg-dark-dark_box text-white py-3 rounded-lg font-semibold h-20 text-center text-base md:text-lg">Library</button>
                    <button class="bg-black dark:bg-dark-dark_box text-white py-3 rounded-lg font-semibold h-20 text-center text-base md:text-lg">Task Center</button>
                </div>
            </div>

            <!-- List Menu -->
            <div class="my-6 space-y-5 text-sm text-black dark:text-white ">
                @livewire('components.list-menu', ['type' => 'reader'], key('reader-menu'))
            </div>

            <!-- Floating Button -->
            <div class="relative max-sm:bottom-[-5rem] sm:bottom-7 right-4 md:right-1 flex justify-end items-end">
                <button class="bg-gradient-to-r from-purple-500 to-blue-500 text-white p-3 md:p-4 rounded-full shadow-lg">
                    <x-heroicon-o-pencil class="md:w-6 md:h-6 w-5 h-5" />
                </button>
            </div>
        </div>
    </div>
</main>
<script src="//unpkg.com/alpinejs" defer></script>