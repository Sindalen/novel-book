<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen flex-col mx-auto items-center justify-center max-w-5xl bg-white antialiased dark:bg-linear-to-b dark:from-neutral-800 dark:to-neutral-800">
        <div class="bg-background flex min-h-svh flex-col items-center justify-center gap-6 py-6 px-2 sm:p-10">
            <div class="flex w-full flex-col gap-2">
                {{ $slot }}
            </div>
        </div>
        @livewire('partials.footer')
        @fluxScripts
    </body>
</html>
