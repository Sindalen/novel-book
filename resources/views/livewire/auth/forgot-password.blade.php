<div x-data="{ showAccount: false }" class="flex flex-col gap-10">
    <div x-show="!showAccount" x-transition
        class="flex flex-col gap-6 bg-[#D9D9D9] dark:bg-neutral-800 py-6 px-4 sm:px-10 rounded-xl dark:text-white">
        <x-auth-header class="dark:text-white" :title="__('Find Your Account')" :description="__('Please enter your email address or mobile number to search for your account.')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form wire:submit.prevent="sendPasswordResetLink" class="flex flex-col gap-6">
            <!-- Search Input -->
            <div>
                <input type="text" wire:model.defer="email" placeholder="Enter email, phone number, or username"
                    class="w-full border rounded-md block disabled:shadow-none dark:shadow-none text-sm py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5" />
                @error('email')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-x-4 justify-end flex rtl:space-x-reverse text-center text-sm text-white">
                <button type="button" wire:click="$redirect(route('login'))"
                    class="px-6 py-2 text-xs md:text-sm bg-black dark:bg-dark-dark_box rounded-sm">Cancel</button>
                <button type="submit"
                    class="px-6 py-2 text-xs md:text-sm bg-black dark:bg-dark-dark_box rounded-sm">Search</button>
            </div>
        </form>
    </div>

    @if(count($users) > 0)
        @foreach ($users as $user)
            <div x-show="showAccount" x-transition.opacity @click.away="showAccount = false" x-init="showAccount = true"
                class="fixed inset-0 z-50 flex items-center justify-center">
                <div class="flex flex-col gap-6 bg-light-box dark:bg-neutral-800 py-6 px-4 sm:px-10 rounded-xl w-[34rem] mx-3">

                    <!-- User Info Section -->
                    <div class="flex flex-row items-start text-center pt-1 gap-x-4 sm:gap-x-10">
                        <form action="" method="POST" enctype="multipart/form-data" class="flex flex-col items-center">
                            @csrf
                            <div class="relative group">
                                <img src="{{ $user['avatar'] ?? asset('default-avatar.png') }}" alt="User Avatar"
                                    class="rounded-full w-28 h-28 object-cover bg-black dark:bg-white group-hover:opacity-75 transition-opacity">

                                <div
                                    class="absolute inset-[3px] flex items-end justify-end opacity-100 group-hover:opacity-100 transition-opacity">
                                    <span class="bg-gray-500 bg-opacity-70 text-white p-1 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </span>
                                </div>

                                <input type="file" id="avatar-upload-{{ $user['id'] }}" name="avatar"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                    accept="image/jpeg,image/png,image/jpg,image/gif" onchange="this.form.submit()">
                            </div>
                        </form>

                        <div class="space-y-4 text-black dark:text-white">
                            <h2 class="text-start">
                                <p class="font-semibold text-xl md:text-2xl">{{ $user['name'] ?? 'No name' }}</p>
                                <p class="text-base md:text-lg">@ {{ $user['username'] ?? 'No username' }}</p>
                            </h2>
                            <h2 class="text-start">
                                <p class="text-xs md:text-sm">{{ $user['email'] ?? 'No email' }}</p>
                                <p class="text-xs md:text-sm">Create time :
                                    {{ isset($user['created_at']) ? \Carbon\Carbon::parse($user['created_at'])->format('d-m-Y') : 'Unknown' }}
                                </p>
                            </h2>
                        </div>
                    </div>

                    <div class="space-x-4 justify-end flex rtl:space-x-reverse text-center text-sm text-white">
                        <button @click="showAccount = false"
                            class="px-6 py-2 text-xs md:text-sm bg-black dark:bg-dark-dark_box rounded-sm">Cancel</button>

                        <button wire:click="confirmUser({{ $user['id'] }})"
                            class="px-6 py-2 text-xs md:text-sm bg-blue-700 rounded-sm">Confirm</button>
                    </div>

                </div>
            </div>
        @endforeach
    @endif
</div>