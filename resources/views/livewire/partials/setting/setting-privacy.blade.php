<div class="p-4 space-y-4 text-left mt-6">
    <div class="flex items-center space-x-2 mb-4">
        <button wire:click="$set('showPrivacy', false)" class="p-1 rounded-full hover:bg-gray-100">
            <x-heroicon-o-arrow-left class="w-5 h-5" />
        </button>
        <h2 class="text-lg font-semibold">Setting and Privacy</h2>
    </div>

    <div class="space-y-5">
        @livewire('components.list-menu', ['type' => 'privacy'], key('privacy-menu'))
    </div>
</div>
