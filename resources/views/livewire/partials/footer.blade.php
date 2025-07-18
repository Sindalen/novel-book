<div class="w-full mx-auto fixed bottom-0 left-0 right-0 bg-white dark:bg-neutral-800 border-t-2 pt-2 dark:border-0 flex justify-around items-center h-13">
    <ul class="flex items-center justify-between w-full max-w-3xl px-4">

        {{-- Novel Tab --}}
        <li>
            <a href="/" class="js-nav-link flex flex-col items-center group" data-tab="home">
                <x-heroicon-s-book-open class="nav-icon w-6 h-6" />
                <span class="nav-text text-xs">Novel</span>
            </a>
        </li>

        {{-- Click Tab --}}
        <li>
            <a href="/click" class="js-nav-link flex flex-col items-center group" data-tab="home">
                <x-heroicon-s-calendar class="nav-icon w-6 h-6" />
                <span class="nav-text text-xs">Click</span>
            </a>
        </li>

        {{-- Me Tab --}}
        <li>
            <a href="/reader_profile" class="js-nav-link flex flex-col items-center group" data-tab="me">
                <x-heroicon-s-user class="nav-icon w-6 h-6" />
                <span class="nav-text text-xs">Me</span>
            </a>
        </li>

    </ul>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navLinks = document.querySelectorAll('.js-nav-link');

        function updateFooterNav() {
            const path = window.location.pathname;

            navLinks.forEach(link => {
                const icon = link.querySelector('.nav-icon');
                const text = link.querySelector('.nav-text');

                // Get href of this link
                const linkPath = link.getAttribute('href');

                if (path === linkPath) {
                    icon.classList.add('text-blue-700', 'dark:text-blue-400');
                    icon.classList.remove('text-gray-600', 'dark:text-gray-300');

                    text.classList.add('text-blue-700', 'dark:text-blue-400');
                    text.classList.remove('text-gray-600', 'dark:text-gray-300');
                } else {
                    icon.classList.remove('text-blue-700', 'dark:text-blue-400');
                    icon.classList.add('text-gray-600', 'dark:text-gray-300');

                    text.classList.remove('text-blue-700', 'dark:text-blue-400');
                    text.classList.add('text-gray-600', 'dark:text-gray-300');
                }
            });
        }

        updateFooterNav();
        window.addEventListener('popstate', updateFooterNav);

        // Handle navigation with delay to allow path to update
        document.querySelectorAll('.js-nav-link').forEach(link => {
            link.addEventListener('click', () => {
                setTimeout(updateFooterNav, 100);
            });
        });
    });
</script>

