<div class="flex flex-col gap-6 bg-[#D9D9D9] dark:bg-neutral-800 py-6 px-4 sm:px-8 rounded-xl">
    <h1 class="text-2xl font-bold text-center">
        {{ __('Login') }}
    </h1>

    <form wire:submit.prevent="login" class="flex flex-col gap-6">
        <!-- Login Input -->
        <flux:input wire:model="login" :label="__('Email / Phone / Username')" type="text" required autofocus
            autocomplete="username" placeholder="email@example.com or +85512345678 or yourusername" />
        @error('login')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror

        <!-- Password Input -->
        <flux:input wire:model="password" :label="__('Password')" type="password" required
            autocomplete="current-password" :placeholder="__('Password')" viewable />
        @error('password')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-sm">
            <div class="flex items-start gap-2">
                <input type="checkbox" wire:model="remember" id="remember"
                    class="mt-1 w-4 h-4 rounded border-zinc-300 dark:border-zinc-700" />
                <label for="remember" class="text-sm text-zinc-700 dark:text-white">
                    Remember me
                </label>
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    class="inline-block text-blue-600 rounded-sm text-sm leading-normal hover:underline">
                    Forgot password?
                </a>
            @endif
        </div>

        <div class="flex items-center justify-end mx-auto">
            <flux:button variant="primary" type="submit" class="w-28 bg-black dark:bg-dark-dark_box text-white ">
                {{ __('Login') }}
            </flux:button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-white">
            {{ __('Don\'t have an account?') }}
            <a href="{{ route('register') }}"
                class="inline-block pl-1 text-blue-600 rounded-sm text-sm leading-normal hover:underline">
                {{ __('Register') }}
            </a>
        </div>
    @endif
</div>