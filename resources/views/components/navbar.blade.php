<style>
    [drawer-backdrop] {
        display: none !important;
    }
</style>

<section
    class="fixed h-[4rem] xl:h-[5rem] inset-0 flex justify-between items-center px-4 xl::px-10 z-[21] bg-white shadow-md">
    <div class="flex-1">
        <img src="{{ asset($nav->image) }}" alt="Logo" class="w-20 xl:w-32 h-auto">
    </div>

    <div class="flex-2 hidden lg:flex items-center justify-center">
        <ul class="flex items-center gap-6 xl:gap-10">
            <li>
                <a href="{{ route('home') }}"
                    class="px-2 py-[24px] xl:py-[30px] nav_link text-[14px] xl:text-[18px] text-[#1e1e1e] {{ Route::currentRouteName() === 'home' ? 'active' : '' }}">
                    {{ __("messages.home") }}
                </a>
            </li>
            <li>
                <a href="{{ route('about-us') }}"
                    class="px-2 py-[24px] xl:py-[30px] nav_link text-[14px] xl:text-[18px] text-[#1e1e1e] {{ Route::currentRouteName() === 'about-us' ? 'active' : '' }}">
                    {{ __("messages.about_us") }}
                </a>
            </li>

        </ul>

        <div class="relative ml-4" x-data="{ open: false }" @click.outside="open = false">

            @php
                $locale = session('locale', app()->getLocale());
            @endphp

            <!-- DEFAULT FLAG (CURRENT LANGUAGE) -->
            <button @click="open = !open" class="flex items-center gap-2">
                @if ($locale === 'en')
                    <img src="{{ asset('assets/images/flag/usa-flag.png') }}" class="w-10 h-6" alt="English">
                @elseif ($locale === 'kh')
                    <img src="{{ asset('assets/images/flag/kh-flag.png') }}" class="w-10 h-6" alt="Khmer">
                @else
                    <!-- Chinese SVG Flag -->
                    <img src="{{ asset('assets/images/flag/ch-flag.png') }}" class="w-8 h-5">
                @endif

                <!-- Dropdown Icon -->
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- DROPDOWN -->
            <div x-show="open" x-transition
                class="absolute right-0 mt-2 bg-white shadow-md rounded p-2 space-y-2 z-50 px-6 pr-10">

                @if ($locale !== 'en')
                    <a href="{{ route('lang.switch', 'en') }}" class="flex items-center gap-2">
                        <img src="{{ asset('assets/images/flag/usa-flag.png') }}" class="w-8 h-5">
                        <span>English</span>
                    </a>
                @endif

                @if ($locale !== 'kh')
                    <a href="{{ route('lang.switch', 'kh') }}" class="flex items-center gap-2">
                        <img src="{{ asset('assets/images/flag/kh-flag.png') }}" class="w-8 h-5">
                        <span>Khmer</span>
                    </a>
                @endif

                @if ($locale !== 'cn')
                    <a href="{{ route('lang.switch', 'cn') }}" class="flex items-center gap-2">
                        <!-- Chinese SVG -->
                        <img src="{{ asset('assets/images/flag/ch-flag.png') }}" class="w-8 h-5">
                        <span>Chinese</span>
                    </a>
                @endif
            </div>
        </div>


    </div>

    <div class="flex items-center px-2 lg:hidden" x-data="{ open: false }" @click.outside="open = false">

        @php
            $locale = session('locale', app()->getLocale());
        @endphp

        <!-- LANGUAGE BUTTON -->
        <div class="relative mr-4 ">
            <button @click="open = !open" class="flex items-center gap-1">
                @if ($locale === 'en')
                    <img src="{{ asset('assets/images/flag/usa-flag.png') }}" class="w-10 h-6" alt="English">
                @elseif ($locale === 'kh')
                    <img src="{{ asset('assets/images/flag/kh-flag.png') }}" class="w-10 h-6" alt="Khmer">
                @else
                    <!-- Chinese SVG -->
                    <img src="{{ asset('assets/images/flag/ch-flag.png') }}" class="w-8 h-5">
                    {{-- <img src="{{ asset('assets/images/flag/ch-flag.png') }}" class="w-8 h-5"> --}}
                @endif

                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- DROPDOWN -->
            <div x-show="open" x-transition
                class="absolute left-0 mt-2 bg-white shadow-lg rounded-md p-4 pr-10 px-2 space-y-2 z-50">

                @if ($locale !== 'en')
                    <a href="{{ route('lang.switch', 'en') }}" class="flex items-center gap-2">
                        <img src="{{ asset('assets/images/flag/usa-flag.png') }}" class="w-8 h-5">
                        <span class="text-sm">English</span>
                    </a>
                @endif

                @if ($locale !== 'kh')
                    <a href="{{ route('lang.switch', 'kh') }}" class="flex items-center gap-2">
                        <img src="{{ asset('assets/images/flag/kh-flag.png') }}" class="w-8 h-5">
                        <span class="text-sm">Khmer</span>
                    </a>
                @endif

                @if ($locale !== 'cn')
                    <a href="{{ route('lang.switch', 'cn') }}" class="flex items-center gap-2">
                        <img src="{{ asset('assets/images/flag/ch-flag.png') }}" class="w-8 h-5">
                        <span class="text-sm">Chinese</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- MOBILE MENU BUTTON -->
        <button class="text-[#FF3217]" type="button" data-drawer-target="drawer-example"
            data-drawer-show="drawer-example" aria-controls="drawer-example">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="#FF3217"
                stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h6v6h-6z" />
                <path d="M14 4h6v6h-6z" />
                <path d="M4 14h6v6h-6z" />
                <path d="M17 17m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
            </svg>
        </button>
    </div>


    <!-- drawer component -->
    <div id="drawer-example"
        class="fixed top-0 left-0 h-screen overflow-y-auto transition-transform -translate-x-full bg-white w-80 z-[9999]"
        tabindex="-1" aria-labelledby="drawer-label">
        <div class="p-4">
            <button type="button" data-drawer-hide="drawer-example" aria-controls="drawer-example"
                class="text-[#1e1e1e] bg-transparent rounded-lg text-sm w-8 h-8 flex items-center justify-center">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                </svg>
                <span class="sr-only">Close menu</span>
            </button>
        </div>

        <hr class="border border-t-1 border-[#FF3217]">

        <ul class="flex flex-col w-full items-start gap-4 xl:gap-10 p-4">
            <li>
                <a href="{{ route('home') }}"
                    class="block px-2 py-2 text-[16px] xl:text-[18px] text-[#000] drawer-link {{ Route::currentRouteName() === 'home' ? 'font-[600] text-[#FF3217]' : '' }}">
                    {{ __("messages.home") }}
                </a>
            </li>
            <li>
                <a href="{{ route('about-us') }}"
                    class="block px-2 py-2 text-[16px] xl:text-[18px] text-[#000] drawer-link {{ Route::currentRouteName() === 'about-us' ? 'font-[600] text-[#FF3217]' : '' }}">
                    {{ __("messages.about_us") }}
                </a>
            </li>
        </ul>
    </div>
</section>