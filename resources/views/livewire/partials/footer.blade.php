<div class="">
    <nav class="max-w-[80rem] mx-auto fixed bottom-0 left-0 right-0 bg-white dark:bg-neutral-800 border-t-2 pt-2 dark:border-0 flex justify-around items-center h-13">
        <button wire:click="setTab('novel')" class="flex flex-col justify-end items-center {{ $activeTab === 'novel' ? 'text-blue-700' : 'dark:text-white text-gray-600' }}">
            <x-heroicon-s-book-open class="w-6 h-6" />
            <span class="text-xs text-black dark:text-white">Novel</span>
        </button>

        <button wire:click="setTab('clik')" class="flex flex-col items-center {{ $activeTab === 'clik' ? 'text-blue-700' : 'dark:text-white text-gray-600' }}">
            <x-heroicon-s-calendar class="w-6 h-6" />
            <span class="text-xs text-black dark:text-white">Clik</span>
        </button>

        <button wire:click="setTab('me')" class="flex flex-col items-center {{ $activeTab === 'me' ? 'text-blue-700' : 'dark:text-white text-gray-600' }}">
            <x-heroicon-s-user class="w-6 h-6" />
            <span class="text-xs text-black dark:text-white">Me</span>
        </button>
    </nav>
</div>
