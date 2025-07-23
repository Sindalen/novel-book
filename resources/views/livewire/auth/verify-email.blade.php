<div class="flex justify-center items-center">
    <div class="bg-light-box dark:bg-dark-box relative rounded-xl py-8 sm375:px-4 sm500:p-8 px-2 w-full max-w-md text-center space-y-4">
        <h3 class="text-xl sm:text-2xl font-semibold">Verification Code</h3>

        <div class="flex justify-around sm500:space-x-3.5 pt-2">
            @foreach(range(0, 5) as $i)
                <input type="text" maxlength="1"
                    wire:model.lazy="code.{{ $i }}"
                    class="sm425:w-12 sm425:h-14 w-10  h-12 text-center text-xl rounded-sm focus:outline-none bg-white dark:bg-dark-dark_box"
                    autocomplete="off" />
            @endforeach
        </div>

        <div class="flex justify-enter flex-col space-x-4 pt-4 max-sm:px-1">
            <button @click="showVerifiy = false"
                    class="bg-blue text-white px-6 py-2 rounded-sm hover:opacity-90">
                Verify
            </button>
            <div class="text-center text-sm text-zinc-600 dark:text-white mt-4">
                {{ __("Didn't receive the code?") }}
                <a href="" class="text-blue-600 hover:underline">{{ __('Resend') }}</a>
            </div>
        </div>
    </div>

    <!-- Settings Popup Modal -->
    {{-- <section x-show="showVerifiy" x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40" @click.away="showVerifiy = false">
        
        <div class="absolute inset-0"></div>
        
        <div class="bg-light-box dark:bg-dark-box relative rounded-xl p-8 w-full max-w-md text-center space-y-4">
            <button @click="showVerifiy = false"  class="absolute top-0 right-4 text-logo_color hover:text-pink text-3xl">
                &times;
            </button>
            <h2 class="text-base sm:text-xl font-bold">Please fill in the code below</h2>
            <h3 class="text-base sm:text-xl font-bold">Verification Code</h3>

            <div class="flex justify-center space-x-2 pt-2">
                @foreach(range(0, 5) as $i)
                    <input type="text" maxlength="1"
                        wire:model.lazy="code.{{ $i }}"
                        class="w-12 h-14 text-center text-xl rounded-md focus:outline-none bg-white"
                        autocomplete="off" />
                @endforeach
            </div>

            <div class="flex justify-end space-x-4 pt-4">
                <button @click="showVerifiy = false"
                        class="bg-black text-white px-6 py-2 rounded hover:opacity-90">
                    Cancel
                </button>
                <button wire:click="confirm"
                        class="bg-black text-white px-6 py-2 rounded hover:opacity-90">
                    Confirm
                </button>
            </div>
        </div>
    </section> --}}
</div>
