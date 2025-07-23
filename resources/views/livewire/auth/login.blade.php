<div class="flex flex-col gap-6 bg-[#D9D9D9] dark:bg-neutral-800 py-6 px-4 sm:px-8 rounded-xl mx-2">
    <h1 class="text-2xl font-bold text-center">
        {{ __('Login') }}
    </h1>

    <form wire:submit="login" class="flex flex-col gap-4">
        <!-- Email Address -->
        <flux:input wire:model="identifier" :label="__('Email address, username, or phone number')" type="text" required
            autofocus autocomplete="email" placeholder="email@example.com or username or 012345678" />


        <!-- Password -->
        <div class="relative">
            <flux:input wire:model="password" :label="__('Password')" type="password" required
                autocomplete="current-password" :placeholder="__('Password')" viewable />

        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-sm">
            <div class="flex items-start gap-2">
                <input type="checkbox" wire:model="remember" id="remember"
                    class="mt-1 w-4 h-4 rounded border-zinc-300 dark:border-zinc-700 text-black dark:text-white focus:ring-black dark:focus:ring-white" />
                <label for="remember" class="text-sm text-zinc-700 dark:text-zinc-300">
                    {{ __('Remember me') }}
                </label>
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    class="inline-block text-blue-600 hover:text-blue-800 dark:hover:text-blue-400 hover:underline border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <div class="flex items-center justify-end mx-auto">
            <button wire:click="login" type="button"
                class="w-28 px-4 py-2 bg-black dark:bg-white text-white dark:text-black rounded hover:bg-gray-800 dark:hover:bg-gray-200 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black dark:focus:ring-white">
                {{ __('Login') }}
            </button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            {{ __("Don't have an account?") }}
            <a href="{{ route('register') }}"
                class="inline-block pl-1 text-blue-600 hover:text-blue-800 dark:hover:text-blue-400 hover:underline border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                {{ __('Register') }}
            </a>
        </div>
    @endif
</div>