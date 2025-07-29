<div class="flex justify-center items-center">
    <div
        class="bg-light-box dark:bg-dark-box relative rounded-xl py-8 sm375:px-4 sm500:p-8 px-2 w-full max-w-md text-center space-y-4">
        <h3 class="text-xl sm:text-2xl font-semibold">Verification Code</h3>

        <div class="flex justify-around sm500:space-x-3.5 pt-2">
            @foreach(range(0, 5) as $i)
                <input type="text" maxlength="1" wire:model.lazy="code.{{ $i }}"
                    class="sm425:w-12 sm425:h-14 w-10  h-12 text-center text-xl rounded-sm focus:outline-none bg-white dark:bg-dark-dark_box"
                    autocomplete="off" />
            @endforeach
        </div>

        <div class="flex justify-enter flex-col space-x-4 pt-4 max-sm:px-1">
            <button wire:click="verifyCode" class="bg-blue text-white px-6 py-2 rounded-sm hover:opacity-90">
                Verify
            </button>

            <div class="text-center text-sm text-zinc-600 dark:text-white mt-4">
                {{ __("Didn't receive the code?") }}
                <a wire:click.prevent="sendVerification" href="#" class="text-blue-600 hover:underline">
                    {{ __('Resend') }}
                </a>
            </div>
        </div>
    </div>


</div>