<div class="flex flex-col gap-6">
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
            placeholder="@alpha"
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
            <flux:checkbox wire:model="remember" :label="__('Remember me')" />

            @if (Route::has('password.request'))
                <flux:link :href="route('password.request')" wire:navigate>
                    {{ __('Forgot password?') }}
                </flux:link>
            @endif
        </div>


        <div class="flex items-center justify-end ">
            <flux:button variant="primary" type="submit" class="w-full bg-color">{{ __('Login') }}</flux:button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            {{ __('Don\'t have an account?') }}
            <flux:link :href="route('register')" wire:navigate>{{ __('Register') }}</flux:link>
        </div>
    @endif

</div>
