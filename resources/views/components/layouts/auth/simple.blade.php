<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
      x-init="
        if (localStorage.getItem('darkMode') === null) {
            localStorage.setItem('darkMode', 'false'); // default to light
        }
        document.documentElement.classList.toggle('dark', darkMode);
        $watch('darkMode', value => {
            document.documentElement.classList.toggle('dark', value);
            localStorage.setItem('darkMode', value);
        });
      ">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" href="{{ asset('image/home/logo.svg') }}" type="image/x-icon">
        <title>Alpha Legend</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">

        @vite(['resources/js/app.js'])
        @include('partials.head')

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
                                box: '#D9D9D9',
                                light_box: '#E2E5E9'
                            }
                        },
                        screens: {
                            sm375: '375px',
                            sm425: '425px',
                            sm573: '573px',
                            sm500: '500px',
                            sm767: '767px',
                            sm879: '879px',
                            lgm: '1025px',
                            lgmd: '1100px',
                            lg: '1200px',
                            lglg: '1300px',
                            lgl: '2000px',
                        }
                    }
                }
            }
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const darkMode = localStorage.getItem('darkMode') === 'false';
                document.documentElement.classList.toggle('dark', darkMode);
            });

            window.addEventListener('go-back', event => {
                window.history.back();
            });
        </script>

        @livewireStyles
    </head>
    <body class="min-h-screen antialiased bg-white text-black dark:bg-[#1c1c1d] dark:text-white">
        <div class="bg-background flex min-h-svh flex-col items-center justify-center gap-6 p-3 md:p-10">
            <div class="flex w-full max-w-xl flex-col gap-2">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 font-medium" wire:navigate>

                    <span class="sr-only">{{ config('app.name', 'Laravel') }}</span>
                </a>
                <div class="flex flex-col gap-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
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