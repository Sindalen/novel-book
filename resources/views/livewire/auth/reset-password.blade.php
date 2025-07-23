<div class="flex flex-col gap-6 bg-light-box dark:bg-dark-box py-8 px-4 sm:px-8 rounded-xl mx-2">
    <x-auth-header :title="__('Change password')" :description="__('Your password must be at least 6 characters long and contain numbers, letters, and special characters (!$@%).')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="resetPassword" class="flex flex-col gap-6">
        <!-- Email Address -->
        {{-- <flux:input
            wire:model="email"
            :label="__('Email')"
            type="email"
            required
            autocomplete="email"
        /> --}}

        <!-- Password -->
        <flux:input
            wire:model="password"
            :label="__('Password')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('New Password')"
            viewable
        />

        <!-- Confirm Password -->
        <flux:input
            wire:model="password_confirmation"
            :label="__('Confirm password')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('Retype your new password')"
            viewable
        />

        <div class="space-x-4 justify-end flex rtl:space-x-reverse text-center text-sm text-white">
            <button class="px-6 py-2 text-xs md:text-sm bg-black dark:bg-dark-dark_box rounded-sm">Cancel</button>
            <button class="px-6 py-2 text-xs md:text-sm bg-black dark:bg-dark-dark_box rounded-sm">Confirm</button>
        </div>
    </form>
</div>
