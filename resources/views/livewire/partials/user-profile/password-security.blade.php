<div class="flex-col p-4 space-y-4 flex w-full md:w-[45rem] md:mx-auto min-h-screen">
    @if ($view === 'main')
        @livewire('components.header-page', ['title' => 'Password and Security'], key('header-name'))

        <div x-data="{ showSecuritySettings: false }" class="flex flex-col">
            <div class="space-y-2">
                <h2 class="font-semibold text-sm md:text-base">Login & recocovery</h2>
                <p class="text-xs md:text-sm text-gray-500">Update your password, choose how you log in, and set up ways to recover your account.</p>
            </div>
            <div class="space-y-3 mt-4">
                <!-- Change PW -->
                <div class="flex items-center justify-between bg-white rounded-xl p-4 border border-gray-200 cursor-pointer"
                    wire:click="$set('view', 'pw')">
                    <p class="font-semibold">Change Passwork</p>
                    <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
                </div>

                <!-- Change PK -->
                <div class="flex items-center justify-between bg-white rounded-xl p-4 border border-gray-200 cursor-pointer"
                    wire:click="$set('view', 'pk')">
                    <p class="font-semibold">Change Passkey</p>
                    <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
                </div>

                <!-- Security -->
                <div class="flex items-center justify-between bg-white rounded-xl p-4 border border-gray-200 cursor-pointer"
                    wire:click="$set('view', 'security')">
                    <p class="font-semibold">Security</p>
                    <x-heroicon-o-chevron-right class="w-5 h-5 text-gray-700" />
                </div>
            </div>
        </div>
    @elseif ($view === 'pw')

    @elseif ($view === 'pk')

    @elseif ($view === 'security')
        
    @endif
</div>
