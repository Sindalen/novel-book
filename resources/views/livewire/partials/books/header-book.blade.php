<div class="py-3 flex justify-between items-center">
    <h1 class="text-lg font-semibold text-black dark:text-white flex items-center gap-2">
        <x-dynamic-component :component="$icon" class="w-5 h-5" />
        {{ $title }}
    </h1>


    <a href="{{ $route ?? url()->previous() }}">
        <button onclick="goBack()" type="button" class="goback py-2 ml-0 text-md rounded-md text-gray-700 dark:text-white">
            <x-heroicon-s-chevron-right class="icon w-5 h-5" />
        </button>
    </a>
</div>

<script>
    function goBack() {
        window.history.back();
    }
</script>
