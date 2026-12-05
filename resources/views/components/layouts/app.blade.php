@props(['title' => null, 'description' => null, 'image' => null, 'canonical' => null, 'noindex' => false, 'jsonLd' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $seoTitle       = $title ?: 'Ovia - Straight to your Door';
        $seoDescription = $description ?: config('ovia.description');
        $seoImage       = $image ?: asset('images/og-image.jpg');
        $seoUrl         = $canonical ?: url()->current();
        // private pages must never appear in search results
        $seoNoindex     = $noindex || request()->is('login', 'register', 'forgot-password', 'reset-password/*', 'account', 'account/*', 'checkout', 'checkout/*', 'admin', 'admin/*');
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <link rel="canonical" href="{{ $seoUrl }}">
    <meta name="robots" content="{{ $seoNoindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large' }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('ovia.name') }}">
    <meta property="og:locale" content="en_KE">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoUrl }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    @if($jsonLd)
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @endif

    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0b3d1e">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Ovia">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="apple-touch-icon" href="/images/pwa/icon-192.png">
    <link rel="icon" type="image/png" href="/images/pwa/icon-192.png">

    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; scroll-padding-top: 7rem; }
        body { font-family: 'Urbanist', ui-sans-serif, system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" class="bg-white text-gray-900 antialiased flex flex-col min-h-screen">

    @php
        $store   = \App\Models\StoreSetting::status();
        $phone   = '07445567785';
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

    {{-- ============ TOP BAR (contacts) ============ --}}
    <div class="bg-[#0b3d1e] text-[#fbf3e4] text-xs sm:text-sm">
        <div class="max-w-7xl mx-auto px-5 lg:px-8 py-2 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4 sm:gap-6">
                <a href="tel:{{ $phone }}" class="flex items-center gap-2 font-semibold hover:text-[#f5a524] transition-colors">
                    <svg class="w-4 h-4 text-[#f5a524]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.3a1 1 0 01.95.68l1.1 3.3a1 1 0 01-.5 1.2l-1.6.9a11 11 0 005.2 5.2l.9-1.6a1 1 0 011.2-.5l3.3 1.1a1 1 0 01.68.95V19a2 2 0 01-2 2A16 16 0 013 5z"/></svg>
                    {{ $phone }}
                </a>
                <a href="mailto:{{ $orderMail }}" class="hidden sm:flex items-center gap-2 hover:text-[#f5a524] transition-colors">
                    <svg class="w-4 h-4 text-[#f5a524]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/></svg>
                    {{ $orderMail }}
                </a>
            </div>
            <div class="flex items-center gap-4 sm:gap-6">
                <span class="hidden md:flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#f5a524]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11a7 7 0 1114 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    Chania Avenue, Kilimani
                </span>
                <span class="flex items-center gap-2 font-semibold">
                    @if($store['open'])
                        <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#f5a524] opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-[#f5a524]"></span></span>
                    @else
                        <span class="inline-flex h-2 w-2 rounded-full bg-red-400"></span>
                    @endif
                    {{ $store['label'] }}
                </span>
            </div>
        </div>
    </div>

    {{-- ============ MAIN NAVIGATION ============ --}}
    <header class="sticky top-0 z-50 w-full bg-white border-b-[5px] border-double border-[#e3cdb3] transition-shadow duration-300"
            :class="scrolled ? 'shadow-lg' : ''"
            x-data="{ open: false, scrolled: false }"
            x-effect="document.documentElement.classList.toggle('overflow-hidden', open)"
            @scroll.window="scrolled = window.scrollY > 40"
            @keydown.escape.window="open = false">

        <div class="max-w-7xl mx-auto px-5 lg:px-8 flex items-center justify-between gap-6 transition-all duration-300"
             :class="scrolled ? 'py-2' : 'py-4'">

            {{-- logo --}}
            <a href="/" class="flex items-center shrink-0" aria-label="Ovia home">
                <img src="{{ asset('images/logo.png') }}" alt="Ovia" class="w-auto transition-all duration-300"
                     :class="scrolled ? 'h-10 lg:h-12' : 'h-12 lg:h-16'"
                     onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden')">
                <span class="hidden text-4xl font-extrabold tracking-tight text-[#0b3d1e]">OVIA</span>
            </a>

            {{-- links --}}
            <nav class="hidden md:flex items-center gap-5 lg:gap-8" aria-label="Main">
                @foreach($links as $i => [$label, $href, $pattern])
                    @php $active = $pattern && request()->is($pattern); @endphp
                    @if($i > 0)<span class="h-1 w-1 rounded-full bg-[#f5a524]" aria-hidden="true"></span>@endif
                    <a href="{{ $href }}" class="group relative py-2 text-base lg:text-lg font-bold {{ $active ? 'text-[#9a521c]' : 'text-[#0b3d1e]' }} transition-colors hover:text-[#9a521c]">
                        {{ $label }}
                        <span class="absolute inset-x-0 -bottom-0.5 h-0.5 origin-center bg-[#f5a524] transition-transform duration-300 {{ $active ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                    </a>
                @endforeach
            </nav>

            {{-- actions --}}
            <div class="flex items-center gap-2 sm:gap-3">
                @guest('customer')
                    <a href="/login" class="hidden lg:block text-sm font-bold text-[#0b3d1e] hover:text-[#9a521c] transition-colors">Login</a>
                    <a href="/register" class="hidden lg:inline-flex rounded-full border border-[#0b3d1e] px-5 py-2.5 text-sm font-bold text-[#0b3d1e] transition hover:bg-[#0b3d1e] hover:text-white">Sign up</a>
                @else
                    <div class="relative hidden lg:block" x-data="{ menu: false }" @click.outside="menu = false" @keydown.escape="menu = false">
                        <button @click="menu = !menu" class="flex items-center gap-2 text-sm font-bold text-[#0b3d1e] hover:text-[#9a521c] transition-colors">
                            <span class="grid h-9 w-9 place-items-center rounded-full bg-[#0b3d1e] text-white">{{ strtoupper(mb_substr(auth('customer')->user()->name, 0, 1)) }}</span>
                            {{ auth('customer')->user()->firstName() }}
                        </button>
                        <div x-show="menu" x-cloak x-transition class="absolute right-0 top-full z-50 mt-3 w-48 border border-[#e3cdb3] bg-white py-2 shadow-xl">
                            <a href="/account" class="block px-4 py-2.5 text-sm font-bold text-[#0b3d1e] hover:bg-[#fbf3e4]">My account</a>
                            <a href="/account/orders" class="block px-4 py-2.5 text-sm font-bold text-[#0b3d1e] hover:bg-[#fbf3e4]">My orders</a>
                            <form method="POST" action="/logout" class="mt-1 border-t border-[#e3cdb3] pt-1">
                                @csrf
                                <button class="w-full px-4 py-2.5 text-left text-sm font-bold text-[#0b3d1e] hover:bg-[#fbf3e4]">Logout</button>
                            </form>
                        </div>
                    </div>
                @endguest
                <livewire:cart-drawer />
                <a href="/menu" class="hidden sm:inline-flex items-center rounded-full bg-[#f5a524] px-6 py-3 font-extrabold text-[#0b3d1e] transition hover:bg-amber-300 active:scale-95">Order now</a>
                <button class="md:hidden grid h-11 w-11 place-items-center rounded-full bg-[#0b3d1e] text-white" @click="open = true" aria-label="Open menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 8h16M4 16h10"/></svg>
                </button>
            </div>
        </div>

        {{-- mobile menu --}}
        <div x-show="open" x-cloak
             x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="md:hidden fixed inset-0 z-[60] flex flex-col overflow-y-auto bg-[#0b3d1e] text-[#fbf3e4]">
            <div class="flex items-center justify-between px-5 py-4">
                <img src="{{ asset('images/logo-white.png') }}" alt="Ovia" class="h-12 w-auto" onerror="this.style.display='none'">
                <button @click="open = false" class="grid h-11 w-11 place-items-center rounded-full border border-white/30" aria-label="Close menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <nav class="flex-1 px-5 pt-6" aria-label="Mobile">
                @foreach($links as [$label, $href, $pattern])
                    @php $active = $pattern && request()->is($pattern); @endphp
                    <a href="{{ $href }}" @click="open = false"
                       class="flex items-center justify-between border-b border-white/15 py-4 font-serif text-4xl {{ $active ? 'italic text-[#f5a524]' : '' }}">
                        {{ $label }}<span class="text-[#f5a524]" aria-hidden="true">&rarr;</span>
                    </a>
                @endforeach
                @guest('customer')
                    <div class="mt-6 flex gap-6 text-sm font-bold uppercase tracking-widest text-[#f5a524]">
                        <a href="/login">Login</a>
                        <a href="/register">Sign up</a>
                    </div>
                @else
                    <div class="mt-6 flex gap-6 text-sm font-bold uppercase tracking-widest text-[#f5a524]">
                        <a href="/account" @click="open = false">My account</a>
                        <a href="/account/orders" @click="open = false">My orders</a>
                    </div>
                    <form method="POST" action="/logout" class="mt-4 flex items-center gap-4">
                        @csrf
                        <span class="text-[#fbf3e4]">Hi, {{ auth('customer')->user()->firstName() }}</span>
                        <button class="text-sm font-bold uppercase tracking-widest text-[#f5a524]">Logout</button>
                    </form>
                @endguest
            </nav>

            <div class="space-y-1 px-5 pb-8 pt-6 text-sm">
                <a href="tel:{{ $phone }}" class="block font-semibold">{{ $phone }}</a>
                <a href="mailto:{{ $orderMail }}" class="block">{{ $orderMail }}</a>
                <p class="text-[#fbf3e4]/70">Chania Avenue, Kilimani</p>
                <a href="/menu" class="mt-5 block rounded-full bg-[#f5a524] py-3.5 text-center text-base font-extrabold text-[#0b3d1e]">Order now</a>
            </div>
        </div>
    </header>

    {{-- ============ PAGE CONTENT ============ --}}
    <main class="flex-grow">
        {{ $slot }}
    </main>

    {{-- ============ FOOTER ============ --}}
    <footer class="bg-[#9a521c] text-[#fbf3e4]">
        <div class="max-w-7xl mx-auto px-5 lg:px-10 pt-14 md:pt-20">

            {{-- logo between rules --}}
            <div class="flex items-center gap-5 md:gap-8">
                <span class="h-px flex-1 bg-[#fbf3e4]/25"></span>
                <img src="{{ asset('images/logo-white.png') }}" alt="Ovia" class="h-14 md:h-20 w-auto" onerror="this.style.display='none'">
                <span class="h-px flex-1 bg-[#fbf3e4]/25"></span>
            </div>

            <div class="mt-12 md:mt-16 grid grid-cols-2 gap-x-6 gap-y-10 lg:grid-cols-4">
                <div class="col-span-2 sm:col-span-1">
                    <h4 class="mb-4 text-xs font-extrabold uppercase tracking-[.3em] text-[#f5a524]">Visit</h4>
                    <p class="font-serif text-xl leading-snug">Highlands Suites<br>Chania Avenue, Kilimani<br>Nairobi, Kenya</p>
                    <p class="mt-3 text-sm text-[#fbf3e4]/75">{{ $store['label'] }}</p>
                </div>

                <div class="col-span-2 sm:col-span-1">
                    <h4 class="mb-4 text-xs font-extrabold uppercase tracking-[.3em] text-[#f5a524]">Contact</h4>
                    <div class="space-y-1.5">
                        <a href="tel:{{ $phone }}" class="block font-serif text-xl hover:text-[#f5a524] transition-colors">{{ $phone }}</a>
                        <a href="mailto:{{ $orderMail }}" class="block hover:text-[#f5a524] transition-colors">{{ $orderMail }}</a>
                        <a href="mailto:{{ $infoMail }}" class="block hover:text-[#f5a524] transition-colors">{{ $infoMail }}</a>
                    </div>
                </div>

                <div>
                    <h4 class="mb-4 text-xs font-extrabold uppercase tracking-[.3em] text-[#f5a524]">Explore</h4>
                    <nav class="flex flex-col gap-1.5">
                        <a href="/menu" class="hover:text-[#f5a524] transition-colors">Menu</a>
                        <a href="/promotions" class="hover:text-[#f5a524] transition-colors">Offers</a>
                        <a href="#" class="hover:text-[#f5a524] transition-colors">Download Menu</a>
                        <a href="#" class="hover:text-[#f5a524] transition-colors">About us</a>
                        <a href="/#delivery" class="hover:text-[#f5a524] transition-colors">Services</a>
                    </nav>
                </div>

                <div>
                    <h4 class="mb-4 text-xs font-extrabold uppercase tracking-[.3em] text-[#f5a524]">Follow</h4>
                    <nav class="flex flex-col gap-1.5">
                        @foreach(['Facebook', 'Instagram', 'Tiktok'] as $social)
                            <a href="#" class="group inline-flex items-center gap-1.5 hover:text-[#f5a524] transition-colors">{{ $social }}<span class="text-xs opacity-0 -translate-x-1 transition group-hover:opacity-100 group-hover:translate-x-0" aria-hidden="true">&rarr;</span></a>
                        @endforeach
                    </nav>
                </div>
            </div>
        </div>

        <div class="mt-12 md:mt-16 border-t border-[#fbf3e4]/20">
            <div class="max-w-7xl mx-auto px-5 lg:px-10 py-5 flex flex-col-reverse items-center justify-between gap-3 text-xs sm:flex-row">
                <p>Copyright &copy; {{ date('Y') }} Ovia. All Rights Reserved.</p>
                <div class="flex items-center gap-5">
                    <a href="/privacy" class="hover:text-[#f5a524] transition-colors">Privacy Policy</a>
                    <a href="/terms" class="hover:text-[#f5a524] transition-colors">Terms</a>
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-cookie-settings'))" class="hover:text-[#f5a524] transition-colors">Cookies Settings</button>
                    <button onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" class="grid h-9 w-9 place-items-center rounded-full border border-[#fbf3e4]/40 transition hover:border-[#f5a524] hover:bg-[#f5a524] hover:text-[#0b3d1e]" aria-label="Back to top">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </footer>

    <x-cookie-consent />

    {{-- ============ APP INSTALL (PWA) ============ --}}
    <div x-data="{ show: false, ios: /iphone|ipad|ipod/i.test(navigator.userAgent) }" x-cloak x-show="show"
         @ovia-install-help.window="show = true" @keydown.escape.window="show = false"
         class="fixed inset-0 z-[80] grid place-items-center bg-black/50 p-5" role="dialog" aria-modal="true" aria-label="Install Ovia">
        <div @click.outside="show = false" class="w-full max-w-sm bg-white p-6 shadow-2xl">
            <h3 class="text-2xl font-extrabold text-[#0b3d1e]">Install Ovia</h3>
            <span class="mt-3 block h-1 w-12 bg-[#f5a524]"></span>
            <ol class="mt-5 space-y-3 text-[#0b3d1e]/80">
                <template x-if="ios">
                    <li>Tap the <strong>Share</strong> button in Safari, then choose <strong>Add to Home Screen</strong>.</li>
                </template>
                <template x-if="!ios">
                    <li>Open your browser menu and choose <strong>Install app</strong> or <strong>Add to Home screen</strong>.</li>
                </template>
            </ol>
            <button @click="show = false" class="mt-6 w-full rounded-full bg-[#0b3d1e] py-3.5 font-extrabold text-white transition hover:bg-[#9a521c]">Got it</button>
        </div>
    </div>

    <script data-navigate-once>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
        }

        let installPrompt = null;
        window.addEventListener('beforeinstallprompt', (e) => { e.preventDefault(); installPrompt = e; });
        window.addEventListener('appinstalled', () => { installPrompt = null; });

        // any element with data-pwa-install (the App Store / Google Play buttons)
        document.addEventListener('click', async (e) => {
            if (!e.target.closest('[data-pwa-install]')) return;
            e.preventDefault();

            if (installPrompt) {
                installPrompt.prompt();
                await installPrompt.userChoice;
                installPrompt = null;
            } else {
                window.dispatchEvent(new CustomEvent('ovia-install-help'));
            }
        });
    </script>

</body>
</html>