<div class="space-y-5">
        @if ($type === 'setting')
            <div class="sm:space-y-1">
                @foreach ($menus as $menu)
                    <a href="{{ $menu['route'] }}" class="block"> <!-- Added anchor tag -->
                        <div class="flex items-center justify-between p-2 font-semibold rounded-lg transition-colors duration-200">
                            <div class="flex items-center gap-2 text-xs sm:text-sm text-black dark:text-white">
                                <x-dynamic-component :component="$menu['icon']" class="w-5 h-5" />
                                <span>{{ $menu['label'] }}</span>
                            </div>

                            @if ($menu['label'] === 'Dark Mode')
                                <label class="inline-flex items-center cursor-pointer" @click.stop>
                                    <input type="checkbox" class="sr-only" x-model="darkMode">
                                    <div class=" sm:w-10 sm:h-5 w-8 h-4 bg-gray-300 rounded-full peer peer-checked:bg-black relative">
                                        <div class="sm:w-5 sm:h-5 w-4 h-4 bg-white rounded-full shadow absolute top-0 left-0 transition-transform duration-300"
                                            :class="{'translate-x-full': darkMode}"></div>
                                    </div>
                                </label>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        @elseif ($type === 'privacy')
            <div class="space-y-5">
                @foreach ($privacyMenus as $menu)
                    <a href="{{ $menu['route'] }}" class="block">
                        <div class="flex items-center justify-between">
                            <!-- Left side: Icon + Label + Badge (optional) -->
                            <div class="flex items-center gap-3 relative">
                                @if (Str::endsWith($menu['icon'], '.jpg') || Str::startsWith($menu['icon'], 'image/'))
                                    <img src="{{ asset($menu['icon']) }}" class="w-6 h-6" />
                                @else
                                    <x-dynamic-component :component="$menu['icon']" class="w-6 h-6" />
                                @endif
                                <span>{{ $menu['label'] }}</span>
                            </div>

                            <!-- Right side: Toggle if 'field' is defined -->
                            @if (isset($menu['field']))
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only"
                                        wire:click="toggle('{{ $menu['field'] }}')"
                                        @checked($this->{$menu['field']})>
                                    <div class="w-10 h-5 bg-gray-300 rounded-full relative">
                                        <div class="w-5 h-5 rounded-full shadow absolute top-0 left-0 transform transition-transform duration-300
                                            {{ $this->{$menu['field']} ? 'translate-x-full bg-red-600 text-white text-[10px] font-bold flex items-center justify-center' : 'bg-white' }}">
                                            @if ($menu['field'] === 'eighteenPlus' && $this->eighteenPlus)
                                                18+
                                            @endif
                                        </div>
                                    </div>
                                </label>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        
        @else
            @foreach ($menus as $menu)
            <a href="{{ $menu['route'] }}" class="block">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-sm">
                        <x-dynamic-component :component="$menu['icon']" class="w-5 h-5" />
                        <span>{{ $menu['label'] }}</span>
                    </div>

                    @if ($menu['label'] === 'Dark Mode')
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only" wire:model="darkMode">
                            <div class="w-10 h-5 bg-gray-300 rounded-full peer peer-checked:bg-black relative">
                                <div class="w-5 h-5 bg-white rounded-full shadow absolute top-0 left-0 peer-checked:translate-x-full transition-transform"></div>
                            </div>
                        </label>
                    @endif
                </div>
            </a>
            @endforeach
        @endif
    </div>
</div>