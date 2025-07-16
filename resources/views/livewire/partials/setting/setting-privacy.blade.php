<div class="mx-auto w-full flex flex-col items-center justify-center px-4 py-6">
    <div class="p-4 space-y-10 text-left mt-6 w-full max-w-lg ">
        @livewire('components.header-page', ['title' => 'Setting and Privacy'], key('header-page'))

        <div class="space-y-5">
            @livewire('components.list-menu', ['type' => 'privacy'], key('privacy-menu'))
        </div>
    </div>
</div>
