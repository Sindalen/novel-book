<div class="bg-light-box dark:bg-dark-primary min-h-screen py-6 space-y-6">   
    <!-- Tab Buttons -->
    <div class="flex justify-center p-10">
        <div class="bg-white dark:bg-dark-dark_box rounded-full flex overflow-hidden shadow mb-6">
            <button wire:click="setTab('story')"
                    class="px-6 py-2 font-semibold text-sm focus:outline-none 
                        {{ $activeTab === 'story' ? 'text-gray-400 border-b-2 border-red-500' : 'text-gray-400' }}">
                Story Language
            </button>
            <button wire:click="setTab('system')"
                    class="px-6 py-2 font-semibold text-sm focus:outline-none 
                        {{ $activeTab === 'system' ? 'text-gray-400 border-b-2 border-red-500' : 'text-gray-400' }}">
                System Language
            </button>
        </div>
    </div>

    <!-- Content -->
    @if ($activeTab === 'story')
        <div class="max-w-md mx-auto bg-white dark:bg-dark-box p-6 rounded-xl shadow">
            <h2 class="text-lg font-bold mb-2">Language Preference:</h2>
            <p class="text-sm mb-4 text-gray-700 dark:text-gray-300">
                "Pick a language to discover stories in your preferred language."
            </p>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($storyLanguages as $lang)
                    <li>{{ $lang }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <div class="max-w-md mx-auto bg-white dark:bg-dark-box p-6 rounded-xl shadow">
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($systemLanguages as $lang)
                    <li>{{ $lang }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
    
