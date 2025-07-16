<!-- resources/views/livewire/components/header-page.blade.php -->
<div class="flex items-center px-4 py-3">
    <button wire:click="$dispatch('go-back')" class="text-black dark:text-white hover:text-gray-600">
        <x-heroicon-s-chevron-left class="w-6 h-5" />
    </button>

    <h1 class="flex-1 text-center text-lg font-semibold text-black dark:text-white -ml-6">
        {{ $title }}
    </h1>
</div>

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('go-back', () => {
            history.back();
        });
    });
</script>