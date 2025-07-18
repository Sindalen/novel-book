<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', value => { document.documentElement.classList.toggle('dark', value); localStorage.setItem('darkMode', value); })">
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
            theme: {
                extend: {
                    colors: {
                        dark: {
                            primary: '#1C1C1D',
                            box: '#252728',
                            dark_box: '#3B3D3E'
                        },
                        light: {
                            primary: '#FFFFFF',
                            box: '#CFCFCF',
                            light_box: '#E2E5E9'
                        }
                    }
                }
            }
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize dark mode from localStorage
            const darkMode = localStorage.getItem('darkMode') === 'true';
            document.documentElement.classList.toggle('dark', darkMode);
        });
        window.addEventListener('go-back', event => {
            window.history.back();
        });
    </script>

    @livewireStyles
</head>

<body class="flex-col pb-20 min-h-[100vh-8rem] mx-auto items-center justify-center max-w-5xl bg-white text-black dark:bg-[#1c1c1d] dark:text-white">
    <div class="bg-background min-h-svh flex flex-col items-center">
        <div class="flex w-full flex-col gap-2">
            {{ $slot }}
        </div>
    </div>
    @livewire('partials.footer')
</body>

</html>

<style>
    .bg-light {
        background-color: white; /* Light mode background */
    }
    .bg-dark {
        background-color: #1C1C1D; /* Dark mode background */
    }
    .box-dark {
        background-color: #252728; 
    }
    .box-light_dark {
        background-color: #3B3D3E;
    }
</style>