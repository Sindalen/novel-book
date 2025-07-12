<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: {{ json_encode(request()->cookie('darkMode', false)) }} }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('image/home/logo.svg') }}" type="image/x-icon">
    <title>Alpha Legend</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">


    @vite(['resources/js/app.js'])

    <!-- Tailwind with dark mode support -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize dark mode
            const initialDarkMode = document.documentElement.getAttribute('data-dark-mode') === 'true';
            document.documentElement.classList.toggle('dark', initialDarkMode);

            // Listen for dark mode changes from Livewire
            window.addEventListener('toggle-dark-mode', (event) => {
                const enabled = event.detail.enabled;
                document.documentElement.classList.toggle('dark', enabled);
            });
        });
    </script>

    @livewireStyles
</head>

    <body class="flex-col mx-auto items-center justify-center max-w-5xl bg-white text-black dark:bg-neutral-900 dark:text-white" data-dark-mode="{{ request()->cookie('darkMode', false) }}">
        <div class="bg-background flex flex-col items-center">
            <div class="flex w-full flex-col gap-2">
                {{ $slot }}
            </div>
        </div>
        @livewire('partials.footer')
    </body>
</html>