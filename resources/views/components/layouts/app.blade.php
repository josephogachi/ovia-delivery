<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b3d1e">
    <meta name="description" content="{{ $description ?? 'Ovia — fresh meals delivered straight to your door from Kilimani, Nairobi.' }}">
    <title>{{ $title ?? 'Ovia - Straight to your Door' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; scroll-padding-top: 7rem; }
        body { font-family: 'Urbanist', ui-sans-serif, system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
        :focus-visible { outline: 2px solid #f5a524; outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
</head>
<body id="top" class="flex min-h-screen flex-col bg-white text-gray-900 antialiased">

    @php
        $phone     = '07445567785';
        $orderMail = 'order@ovia.co.ke';
        $infoMail  = 'info@ovia.co.ke';
        $links = [
            ['Home',    '/',            '/'],
            ['Menu',    '/menu',        'menu*'],
            ['Offers',  '/promotions',  'promotions*'],
            ['Service', '/#delivery',   null],
            ['Order',   '/checkout',    'checkout'],
        ];
    @endphp

    {{-- Skip link (keyboard / screen-reader users) --}}
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-[#f5a524] focus:px-5 focus:py-2.5 focus:text-sm focus:font-bold focus:text-[#0b3d1e]">
        Skip to content
    </a>

    {{-- ================= TOP BAR ================= --}}
    <div class="bg-[#0b3d1e] text-[#fbf3e4]">
        <div class="mx-auto flex h-10 max-w-7xl items-center justify-between gap-4 px-4 text-xs sm:px-6 sm:text-[13px] lg:px-8">
            <div class="flex min-w-0 items-center gap-4 sm:gap-5">
                <a href="tel:{{ $phone }}" class="inline-flex items-center gap-2 font-semibold transition-colors hover:text-[#f5a524]">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#f5a524]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.3a1 1 0 01.95.68l1.1 3.3a1 1 0 01-.5 1.2l-1.6.9a11 11 0 005.2 5.2l.9-1.6a1 1 0 011.2-.5l3.3 1.1a1 1 0 01.68.95V19a2 2 0 01-2 2A16 16 0 013 5z"/></svg>
                    {{ $phone }}
                </a>
                <span class="hidden h-3.5 w-px bg-[#fbf3e4]/20 sm:block" aria-hidden="true"></span>
                <a href="mailto:{{ $orderMail }}" class="hidden items-center gap-2 transition-colors hover:text-[#f5a524] sm:inline-flex">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#f5a524]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/></svg>
                    {{ $orderMail }}
                </a>
            </div>

            <div class="flex shrink-0 items-center gap-4 sm:gap-5">
                <span class="hidden items-center gap-2 md:inline-flex">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#f5a524]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11a7 7 0 1114 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    Chania Avenue, Kilimani
                </span>
                <span class="hidden h-3.5 w-px bg-[#fbf3e4]/20 md:block" aria-hidden="true"></span>
                <span class="inline-flex items-center gap-2 font-semibold">
                    <span class="relative flex h-2 w-2" aria-hidden="true">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#f5a524] opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-[#f5a524]"></span>
                    </span>
                    Open every day
                </span>
            </div>
        </div>
    </div>

    {{-- ================= MAIN NAVIGATION ================= --}}
    {{-- Note: no transform/filter on <header>, so the fixed mobile menu still covers the full viewport --}}
    <header class="sticky top-0 z-50 w-full border-b border-[#e3cdb3] bg-white transition-shadow duration-300"
            x-data="{ open: false, scrolled: false }"
            x-init="scrolled = window.scrollY > 40"
            :class="scrolled ? 'shadow-[0_10px_30px_-15px_rgba(11,61,30,0.35)]' : ''"
            x-effect="document.documentElement.classList.toggle('overflow-hidden', open)"
            @scroll.window="scrolled = window.scrollY > 40"
            @keydown.escape.window="open = false">

        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 transition-[height] duration-300 sm:px-6 lg:gap-6 lg:px-8"
             :class="scrolled ? 'h-16 lg:h-[4.5rem]' : 'h-[4.5rem] lg:h-24'">

            {{-- Logo --}}
            <a href="/" class="flex shrink-0 items-center" aria-label="Ovia home">
                <img src="{{ asset('images/logo.png') }}" alt="Ovia" class="w-auto transition-all duration-300"
                     :class="scrolled ? 'h-9 lg:h-11' : 'h-11 lg:h-14'"
                     onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden')">
                <span class="hidden text-3xl font-extrabold tracking-tight text-[#0b3d1e] lg:text-4xl">OVIA</span>
            </a>

            {{-- Desktop links --}}
            <nav class="hidden items-center gap-1 lg:flex xl:gap-2" aria-label="Main">
                @foreach($links as [$label, $href, $pattern])
                    @php $active = $pattern && request()->is($pattern); @endphp
                    <a href="{{ $href }}" @if($active) aria-current="page" @endif
                       class="group relative px-3 py-2 text-[15px] font-bold transition-colors xl:px-4 xl:text-base {{ $active ? 'text-[#9a521c]' : 'text-[#0b3d1e] hover:text-[#9a521c]' }}">
                        {{ $label }}
                        <span class="pointer-events-none absolute inset-x-3 -bottom-0.5 h-0.5 origin-center rounded-full bg-[#f5a524] transition-transform duration-300 xl:inset-x-4 {{ $active ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}" aria-hidden="true"></span>
                    </a>
                @endforeach
            </nav>

            {{-- Actions --}}
            <div class="flex items-center gap-2 sm:gap-3">
                @guest('customer')
                    <a href="/login" class="hidden px-2 py-2 text-sm font-bold text-[#0b3d1e] transition-colors hover:text-[#9a521c] lg:inline-flex">Login</a>
                    <a href="/register" class="hidden items-center rounded-full border border-[#0b3d1e] px-5 py-2.5 text-sm font-bold text-[#0b3d1e] transition hover:bg-[#0b3d1e] hover:text-white lg:inline-flex">Sign up</a>
                @else
                    <div class="relative hidden lg:block" x-data="{ menu: false }" @click.outside="menu = false" @keydown.escape="menu = false">
                        <button type="button" @click="menu = !menu" :aria-expanded="menu.toString()" aria-haspopup="true"
                                class="flex items-center gap-2 rounded-full py-1 pl-1 pr-3 text-sm font-bold text-[#0b3d1e] transition-colors hover:bg-[#fbf3e4]">
                            <span class="grid h-9 w-9 place-items-center rounded-full bg-[#0b3d1e] text-white">{{ strtoupper(mb_substr(auth('customer')->user()->name, 0, 1)) }}</span>
                            <span class="max-w-[8rem] truncate">{{ auth('customer')->user()->firstName() }}</span>
                            <svg class="h-4 w-4 transition-transform duration-200" :class="menu ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div x-show="menu" x-cloak
                             x-transition:enter="transition duration-150 ease-out" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition duration-100 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                             class="absolute right-0 top-full z-50 mt-3 w-52 overflow-hidden rounded-xl border border-[#e3cdb3] bg-white py-1.5 shadow-xl">
                            <a href="/account" class="block px-4 py-2.5 text-sm font-semibold text-[#0b3d1e] hover:bg-[#fbf3e4]">My account</a>
                            <a href="/account/orders" class="block px-4 py-2.5 text-sm font-semibold text-[#0b3d1e] hover:bg-[#fbf3e4]">My orders</a>
                            <form method="POST" action="/logout" class="mt-1.5 border-t border-[#e3cdb3] pt-1.5">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2.5 text-left text-sm font-semibold text-[#9a521c] hover:bg-[#fbf3e4]">Logout</button>
                            </form>
                        </div>
                    </div>
                @endguest

                <livewire:cart-drawer />

                {{-- Shown on tablets (no room for links there) and wide desktops; hidden at lg where nav + auth fill the bar --}}
                <a href="/menu" class="hidden items-center rounded-full bg-[#f5a524] px-6 py-3 text-sm font-extrabold text-[#0b3d1e] shadow-sm transition hover:bg-amber-300 active:scale-95 sm:inline-flex lg:hidden xl:inline-flex xl:text-base">
                    Order now
                </a>

                <button type="button" class="grid h-11 w-11 place-items-center rounded-full bg-[#0b3d1e] text-white transition hover:bg-[#0b3d1e]/90 lg:hidden"
                        @click="open = true" :aria-expanded="open.toString()" aria-controls="mobile-menu" aria-label="Open menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 8h16M4 16h10"/></svg>
                </button>
            </div>
        </div>

        {{-- ================= MOBILE / TABLET MENU ================= --}}
        <div id="mobile-menu" x-show="open" x-cloak role="dialog" aria-modal="true" aria-label="Site menu"
             x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[60] flex flex-col overflow-y-auto bg-[#0b3d1e] text-[#fbf3e4] lg:hidden">

            <div class="mx-auto flex h-[4.5rem] w-full max-w-3xl shrink-0 items-center justify-between px-4 sm:px-6">
                <a href="/" class="flex items-center" aria-label="Ovia home">
                    <img src="{{ asset('images/logo-white.png') }}" alt="Ovia" class="h-11 w-auto"
                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden')">
                    <span class="hidden text-3xl font-extrabold tracking-tight">OVIA</span>
                </a>
                <button type="button" @click="open = false" class="grid h-11 w-11 place-items-center rounded-full border border-[#fbf3e4]/30 transition hover:border-[#f5a524] hover:text-[#f5a524]" aria-label="Close menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <nav class="mx-auto w-full max-w-3xl flex-1 px-4 pt-4 sm:px-6 sm:pt-8" aria-label="Mobile">
                @foreach($links as [$label, $href, $pattern])
                    @php $active = $pattern && request()->is($pattern); @endphp
                    <a href="{{ $href }}" @click="open = false" @if($active) aria-current="page" @endif
                       class="group flex items-center justify-between border-b border-[#fbf3e4]/15 py-4 text-2xl font-bold transition-colors sm:py-5 sm:text-3xl {{ $active ? 'text-[#f5a524]' : 'hover:text-[#f5a524]' }}">
                        {{ $label }}
                        <span class="text-[#f5a524] transition-transform group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                    </a>
                @endforeach

                @guest('customer')
                    <div class="mt-8 grid grid-cols-2 gap-3">
                        <a href="/login" class="rounded-full border border-[#fbf3e4]/40 py-3 text-center text-sm font-bold transition hover:border-[#f5a524] hover:text-[#f5a524]">Login</a>
                        <a href="/register" class="rounded-full border border-[#fbf3e4]/40 py-3 text-center text-sm font-bold transition hover:border-[#f5a524] hover:text-[#f5a524]">Sign up</a>
                    </div>
                @else
                    <div class="mt-8 rounded-2xl bg-[#fbf3e4]/5 p-4 ring-1 ring-[#fbf3e4]/10">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-[#f5a524] font-extrabold text-[#0b3d1e]">{{ strtoupper(mb_substr(auth('customer')->user()->name, 0, 1)) }}</span>
                            <span class="font-semibold">Hi, {{ auth('customer')->user()->firstName() }}</span>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm font-bold uppercase tracking-widest text-[#f5a524]">
                            <a href="/account" @click="open = false" class="hover:text-[#fbf3e4]">My account</a>
                            <a href="/account/orders" @click="open = false" class="hover:text-[#fbf3e4]">My orders</a>
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit" class="font-bold uppercase tracking-widest hover:text-[#fbf3e4]">Logout</button>
                            </form>
                        </div>
                    </div>
                @endguest
            </nav>

            <div class="mx-auto w-full max-w-3xl space-y-1.5 px-4 pb-8 pt-8 text-sm sm:px-6">
                <a href="tel:{{ $phone }}" class="block font-semibold hover:text-[#f5a524]">{{ $phone }}</a>
                <a href="mailto:{{ $orderMail }}" class="block hover:text-[#f5a524]">{{ $orderMail }}</a>
                <p class="text-[#fbf3e4]/70">Chania Avenue, Kilimani</p>
                <a href="/menu" class="!mt-6 block rounded-full bg-[#f5a524] py-3.5 text-center text-base font-extrabold text-[#0b3d1e] transition hover:bg-amber-300">Order now</a>
            </div>
        </div>
    </header>

    {{-- ================= PAGE CONTENT ================= --}}
    <main id="main" class="flex-grow">
        {{ $slot }}
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer class="bg-[#9a521c] text-[#fbf3e4]">
        <div class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 md:pt-20 lg:px-8">

            {{-- Logo between rules --}}
            <div class="flex items-center gap-5 md:gap-8">
                <span class="h-px flex-1 bg-[#fbf3e4]/25" aria-hidden="true"></span>
                <a href="/" aria-label="Ovia home" class="shrink-0">
                    <img src="{{ asset('images/logo-white.png') }}" alt="Ovia" class="h-12 w-auto md:h-16"
                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden')">
                    <span class="hidden text-4xl font-extrabold tracking-tight">OVIA</span>
                </a>
                <span class="h-px flex-1 bg-[#fbf3e4]/25" aria-hidden="true"></span>
            </div>

            <div class="mt-12 grid gap-10 sm:grid-cols-2 md:mt-16 lg:grid-cols-4 lg:gap-8">
                <div>
                    <h2 class="mb-4 text-xs font-extrabold uppercase tracking-[.25em] text-[#f5a524]">Visit</h2>
                    <address class="text-lg font-semibold not-italic leading-relaxed">
                        Highlands Suites<br>Chania Avenue, Kilimani<br>Nairobi, Kenya
                    </address>
                    <p class="mt-3 text-sm text-[#fbf3e4]/75">Open every day</p>
                </div>

                <div>
                    <h2 class="mb-4 text-xs font-extrabold uppercase tracking-[.25em] text-[#f5a524]">Contact</h2>
                    <ul class="space-y-2">
                        <li><a href="tel:{{ $phone }}" class="text-lg font-semibold transition-colors hover:text-[#f5a524]">{{ $phone }}</a></li>
                        <li><a href="mailto:{{ $orderMail }}" class="break-all transition-colors hover:text-[#f5a524]">{{ $orderMail }}</a></li>
                        <li><a href="mailto:{{ $infoMail }}" class="break-all transition-colors hover:text-[#f5a524]">{{ $infoMail }}</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="mb-4 text-xs font-extrabold uppercase tracking-[.25em] text-[#f5a524]">Explore</h2>
                    <ul class="space-y-2">
                        <li><a href="/menu" class="transition-colors hover:text-[#f5a524]">Menu</a></li>
                        <li><a href="/promotions" class="transition-colors hover:text-[#f5a524]">Offers</a></li>
                        <li><a href="#" class="transition-colors hover:text-[#f5a524]">Download Menu</a></li>
                        <li><a href="#" class="transition-colors hover:text-[#f5a524]">About us</a></li>
                        <li><a href="/#delivery" class="transition-colors hover:text-[#f5a524]">Services</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="mb-4 text-xs font-extrabold uppercase tracking-[.25em] text-[#f5a524]">Follow</h2>
                    <ul class="space-y-2">
                        @foreach(['Facebook', 'Instagram', 'Tiktok'] as $social)
                            <li>
                                <a href="#" class="group inline-flex items-center gap-1.5 transition-colors hover:text-[#f5a524]">
                                    {{ $social }}
                                    <span class="text-xs opacity-0 -translate-x-1 transition group-hover:translate-x-0 group-hover:opacity-100" aria-hidden="true">&rarr;</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-12 border-t border-[#fbf3e4]/20 md:mt-16">
            <div class="mx-auto flex max-w-7xl flex-col-reverse items-center justify-between gap-4 px-4 py-5 text-xs sm:flex-row sm:px-6 lg:px-8">
                <p class="text-center sm:text-left">Copyright &copy; {{ date('Y') }} Ovia. All Rights Reserved.</p>
                <div class="flex items-center gap-5">
                    <a href="#" class="transition-colors hover:text-[#f5a524]">Privacy Policy</a>
                    <a href="#" class="transition-colors hover:text-[#f5a524]">Cookies Settings</a>
                    <button type="button" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
                            class="grid h-9 w-9 place-items-center rounded-full border border-[#fbf3e4]/40 transition hover:border-[#f5a524] hover:bg-[#f5a524] hover:text-[#0b3d1e]" aria-label="Back to top">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>