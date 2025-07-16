<!-- resources/views/livewire/components/header-page.blade.php -->
<div class="flex items-center py-3">
    <div class="container-fluid">
        <div class="nav-link d-inline ">
            <a href="{{ $route ?? url()->previous() }}">
                <button onclick="goBack()" type="button" class="goback flex pr-6 py-2 ml-0 text-md rounded-md text-gray-700 items-center">
                    <x-heroicon-s-chevron-left class="icon w-5 h-5" />
                </button>
            </a>
        </div>
    </div>

    <h1 class="flex-1 text-center text-lg font-semibold text-black dark:text-white -ml-6">
        {{ $title }}
    </h1>
</div>
<script>
    function goBack() {
        window.history.back();
    }
</script>
