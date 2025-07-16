<main class="space-y-12">

    {{-- Welcome  --}}
    <div class="text-center space-y-2 text-white dark:text-black bg-black dark:bg-neutral-800 py-8 px-4 sm:px-8 rounded-xl">
        <h2 class="font-bold text-2xl sm:text-3xl ">Welcome to Alpha Legend</h2>
        <p class="font-medium text-lg sm:text-xl ">Step into another world with our legendary</p>
    </div>

    <div class="flex flex-col gap-6 bg-[#D9D9D9] dark:bg-neutral-800 py-6 px-4 sm:px-8 rounded-xl">
        <h1 class="text-2xl font-bold text-center">
            {{ __('Register') }}
        </h1>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form wire:submit="register" class="flex flex-col gap-5">
            <!-- Name -->
            <flux:input
                wire:model="name"
                :label="__('Name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('Full name')"
            />

            <!-- Username -->
            <flux:input
                wire:model="username"
                :label="__('Username')"
                type="text"
                required
                autofocus
                autocomplete="username"
                :placeholder="__('@Username')"
            />

            <!-- Date of Birth -->
            <div class="flex flex-col gap-2">
                <label class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ __('Date of Birth') }}</label>
                <div class="grid grid-cols-3 gap-2">
                    <select wire:model.defer="dob_day" class="w-full border rounded-lg block disabled:shadow-none dark:shadow-none text-base sm:text-sm py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5">
                        <option value="">{{ __('Day') }}</option>
                        @for ($i = 1; $i <= 31; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                        
                    </select>
                    

                    <select wire:model.defer="dob_month" class="w-full border rounded-lg block disabled:shadow-none dark:shadow-none text-base sm:text-sm py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5">
                        <option value="">{{ __('Month') }}</option>
                        @foreach ([
                            'January', 'February', 'March', 'April', 'May', 'June',
                            'July', 'August', 'September', 'October', 'November', 'December'
                        ] as $month)
                            <option value="{{ $month }}">{{ $month }}</option>
                        @endforeach
                    </select>

                    <select wire:model.defer="dob_year" class="w-full border rounded-lg block disabled:shadow-none dark:shadow-none text-base sm:text-sm py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5">
                        <option value="">{{ __('Year') }}</option>
                        @for ($i = now()->year; $i >= 1950; $i--)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <!-- Gender -->
            <div class="flex flex-col gap-2">
                <label class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ __('Genders') }}</label>
                <div class="flex gap-4">
                    @foreach (['Female', 'Male', 'Custom'] as $option)
                        <label class="w-full border rounded-lg block disabled:shadow-none dark:shadow-none text-base sm:text-sm py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5">
                            <div class="flex items-center justify-between mt-[1px]">
                                <span class="text-sm text-zinc-800 dark:text-zinc-200">{{ $option }}</span>
                                <input type="radio" wire:model="gender" value="{{ $option }}" class="form-radio text-blue-600" />
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Email Address -->
            <flux:input
                wire:model="email"
                :label="__('Email or Phone number')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <flux:input
                wire:model="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Password')"
                viewable
            />

            <!-- Confirm Password -->
            {{-- <flux:input
                wire:model="password_confirmation"
                :label="__('Confirm password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Confirm password')"
                viewable
            /> --}}
            <div class="flex items-start gap-2">
                <label for="terms" class="text-sm text-zinc-700 dark:text-zinc-300">
                    {{ __('I agree to the') }} <a href="#" class="text-blue-600 hover:underline">{{ __('[Terms & Policies]') }}</a>.
                </label>
                <input type="checkbox" wire:model="terms" id="terms" class="mt-1 rounded border-zinc-300 dark:border-zinc-700" />
            </div>

            <div class="flex items-center justify-end mx-auto">
                <flux:button type="submit" variant="primary" class="w-26 h-10 ">
                    {{ __('Register') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center no-underline text-sm text-zinc-600 dark:text-zinc-400">
            {{ __('Already have an account?') }}
            <a href="{{ route('login') }}"
                class="inline-block dark:text-[#EDEDEC] text-blue-600 border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                Log in
            </a>
        </div>
    </div>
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