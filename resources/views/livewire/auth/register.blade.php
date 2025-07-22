@php use App\Enums\Gender; @endphp

<main class="flex flex-col gap-6 bg-[#D9D9D9] dark:bg-neutral-800 py-6 px-4 sm:px-8 rounded-xl">
    <h1 class="text-2xl font-bold text-center">{{ __('Register') }}</h1>

    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit.prevent="register" x-data="{ showVerifiy: false }" class="flex flex-col gap-5">
        <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus
            :placeholder="__('Full name')" />

        <flux:input wire:model="username" :label="__('Username')" type="text" required :placeholder="__('@username')" />

        {{-- Date of Birth --}}
        <div class="flex flex-col gap-2">
            <label class="text-sm font-medium text-zinc-700 dark:text-white">{{ __('Date of Birth') }}</label>
            <div class="grid grid-cols-3 gap-2">
                <select wire:model.defer="dob_day" class="form-select bg-white dark:bg-white/10 w-full border rounded-lg block disabled:shadow-none dark:shadow-none text-base sm:text-sm py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-light-primary dark:bg-gray/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-white dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5">
                    <option value="">{{ __('Day') }}</option>
                    @for ($i = 1; $i <= 31; $i++)
                    <option value="{{ $i }}">{{ $i }}</option> @endfor
                </select>

                <select wire:model.defer="dob_month" class="form-select bg-white dark:bg-white/10 w-full border rounded-lg block disabled:shadow-none dark:shadow-none text-base sm:text-sm py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-light-primary dark:bg-gray/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-white dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5">
                    <option value="">{{ __('Month') }}</option>
                    @foreach ([
                            'January',
                            'February',
                            'March',
                            'April',
                            'May',
                            'June',
                            'July',
                            'August',
                            'September',
                            'October',
                            'November',
                            'December'
                        ] as $month)
                        <option value="{{ $month }}">{{ $month }}</option>
                    @endforeach
                </select>

                   
                <select wire:model.defer="dob_year" class="form-select bg-white dark:bg-white/10 w-full border rounded-lg block disabled:shadow-none dark:shadow-none text-base sm:text-sm py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-light-primary dark:bg-gray/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-white dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5">
                    <option value="">{{ __('Year') }}</option>
                    @for ($i = now()->year; $i >= 1950; $i--) <option value="{{ $i }}">{{ $i }}</option> @endfor
                </select>
            </div>
        </div>

        {{-- Gender --}}
        <div class="flex flex-col gap-2">
            <label class="text-sm font-medium text-zinc-700 dark:text-white">{{ __('Gender') }}</label>
            <div class="flex gap-4">
                @foreach (Gender::getGenders() as $id => $text)
                    <label class="w-full border rounded-lg block text-sm py-2 px-3 bg-white dark:bg-white/10 text-zinc-700 dark:text-white shadow-xs border-zinc-200 dark:border-white/10">
                        <div class="flex items-center justify-between">
                            <span>{{ $text }}</span>
                            <input type="radio" wire:model="gender" value="{{ $id }}" class="form-radio text-blue-600" />
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <flux:input wire:model="contact" :label="__('Email or Phone number')" type="text" required placeholder="email@example.com or +85512345678" />

        <flux:input wire:model="password" :label="__('Password')" type="password" required autocomplete="new-password" :placeholder="__('Password')" viewable />

        <flux:input wire:model="password_confirmation" :label="__('Confirm password')" type="password" required autocomplete="new-password" :placeholder="__('Confirm password')" viewable />

        <div class="flex items-start gap-2">
            <input type="checkbox" wire:model="terms" id="terms" class="mt-1 rounded border-zinc-300 dark:border-zinc-700" />
            <label for="terms" class="text-sm text-zinc-700 dark:text-white">
                {{ __('I agree to the') }} <a href="#" class="text-blue-600 hover:underline">{{ __('[Terms & Policies]') }}</a>.
            </label>
        </div>

        <div class="flex items-center justify-center" @click="showSettings = true">
            <flux:button type="submit" variant="primary" class="w-26 h-10 bg-black dark:bg-dark-dark_box text-white">
                {{ __('Register') }}
            </flux:button>
        </div>
    </form>

    <div class="text-center text-sm text-zinc-600 dark:text-white mt-4">
        {{ __('Already have an account?') }}
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">{{ __('Log in') }}</a>
    </div>

    <!-- Settings Popup Modal -->
    <section x-show="showVerifiy" x-transition.opacity
        class="fixed inset-0 z-50" @click.away="showVerifiy = false">
        
        <!-- Overlay -->
        <div class="absolute inset-0"></div>
        
        <!-- Modal Container -->
        <div class="absolute inset-0 flex justify-center">
            <div class="relative w-full max-w-[60rem] mx-auto">
                <div class="flex justify-end">
                    <div class="bg-white dark:bg-dark-box relative max-w-[17rem] w-full h-[17rem] mt-[72px] md:mt-[6rem] p-4 md:px-4 border-[1.5px] border-gray-200 rounded-2xl" @click.stop>
                        
                        <!-- Close Button -->
                        <button @click="showVerifiy = false" 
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
    </section>
</main>
<script>
    window.addEventListener('toast', event => {
        Toastify({
            text: event.detail.message,
            backgroundColor: event.detail.type === 'success' ? "green" : "red",
            duration: 3000
        }).showToast();
    });
</script>