<div class="flex flex-col gap-6 bg-[#D9D9D9] dark:bg-neutral-800 py-6 px-4 sm:px-8 rounded-xl">
        <h1 class="text-2xl font-bold text-center">
            {{ __('Login') }}
        </h1>


    <!-- Session Status -->

    <form wire:submit="login" class="flex flex-col gap-6 ">
        <!-- Email Address -->
        <flux:input
            wire:model="email"
            :label="__('Username')"
            type="email"
            required
            autofocus
            autocomplete="email"
            placeholder="Enter your login"
        />

        <!-- Password -->
        <flux:input
            wire:model="password"
            :label="__('Password')"
            type="password"
            required
            autocomplete="current-password"
            :placeholder="__('Password')"
            viewable
        />

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-sm">
            <div class="flex items-start gap-2">
                <label for="terms" class="text-sm text-zinc-700 dark:text-zinc-300">
                    Remember me
                </label>
                <input type="checkbox" wire:model="terms" id="terms" class="mt-1 w-4 h-4 rounded border-zinc-300 dark:border-zinc-700" />
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    class="inline-block text-blue-600 border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                    Forgot password?
                </a>
            @endif
        </div>

        <div class="flex items-center justify-end mx-auto">
            <flux:button variant="primary" type="submit" class="w-28 bg-black dark:bg-white">{{ __('Login') }}</flux:button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            {{ __('Don\'t have an account?') }}
            <a href="{{ route('register') }}"
                class="inline-block pl-1 text-blue-600 border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                Register
            </a>
        </div>
    @endif

</div>
