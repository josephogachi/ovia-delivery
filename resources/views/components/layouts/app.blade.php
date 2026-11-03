<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Ovia - Straight to your Door' }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Urbanist', ui-sans-serif, system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
</head>
<body class="bg-white text-gray-900 antialiased flex flex-col min-h-screen">

    {{-- ============ HEADER ============ --}}
    <header class="w-full sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-5 lg:px-8 py-3 flex items-center justify-between">
            <div class="flex items-center gap-10">
                <a href="/" class="flex items-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Ovia" class="h-10 lg:h-11 w-auto"
                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden')">
                    <span class="hidden text-3xl font-extrabold text-[#0b3d1e] tracking-tight">OVIA</span>
                </a>
                <nav class="hidden md:flex gap-8 font-medium text-[#9a521c]">
                    <a href="/" class="hover:text-[#0b3d1e] transition-colors">Home</a>
                    <a href="/#menu" class="hover:text-[#0b3d1e] transition-colors">Menu</a>
                    <a href="/promotions" class="hover:text-[#0b3d1e] transition-colors">Offers</a>
                    <a href="/#delivery" class="hover:text-[#0b3d1e] transition-colors">Service</a>
                    <a href="/checkout" class="hover:text-[#0b3d1e] transition-colors">Order</a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <a href="/checkout" class="relative p-2 text-[#0b3d1e] hover:text-[#9a521c] transition-colors" aria-label="Cart">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </a>
                <a href="/admin" class="hidden md:block bg-[#0b3d1e] text-white px-5 py-2 rounded-full text-sm font-bold hover:bg-green-800 transition-colors">Login</a>
                <button class="md:hidden p-2 text-[#0b3d1e]" @click="open = !open" aria-label="Toggle menu">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>

        <nav x-show="open" x-cloak x-transition class="md:hidden px-5 pb-4 flex flex-col gap-3 font-medium text-[#9a521c]">
            <a href="/">Home</a>
            <a href="/#menu" @click="open=false">Menu</a>
            <a href="/promotions">Offers</a>
            <a href="/#delivery" @click="open=false">Service</a>
            <a href="/checkout">Order</a>
            <a href="/admin" class="font-bold text-[#0b3d1e]">Login</a>
        </nav>
    </header>

    {{-- ============ PAGE CONTENT ============ --}}
    <main class="flex-grow">
        {{ $slot }}
    </main>

    {{-- ============ FOOTER ============ --}}
    <footer class="bg-[#9a521c] text-white">
        <div class="max-w-7xl mx-auto px-5 lg:px-10 py-14 grid gap-10 md:grid-cols-3 text-sm md:text-base">
            <div>
                <img src="{{ asset('images/logo-white.png') }}" alt="Ovia" class="w-56 mb-10"
                     onerror="this.style.display='none'">
                <p class="uppercase">Open to take your orders<br>every day</p>
                <p class="uppercase mt-3">Feedback or queries:<br><span class="normal-case">info@ovia.co.ke</span></p>
            </div>

            <div class="space-y-8">
                <div>
                    <p class="uppercase">Address</p>
                    <p>Highlands Suites<br>Chania Avenue, Kilimani<br>Nairobi, Kenya</p>
                </div>
                <div>
                    <p class="uppercase">Quick links:</p>
                    <nav class="flex flex-col">
                        <a href="#" class="hover:underline">Download Menu</a>
                        <a href="#" class="hover:underline">Privacy Policy</a>
                        <a href="#" class="hover:underline">Cookies Settings</a>
                        <a href="#" class="hover:underline">About us</a>
                        <a href="#" class="hover:underline">Services</a>
                    </nav>
                </div>
            </div>

            <div class="space-y-8">
                <div>
                    <p class="uppercase">Follow us on</p>
                    <nav class="flex flex-col">
                        <a href="#" class="hover:underline">Facebook</a>
                        <a href="#" class="hover:underline">Instagram</a>
                        <a href="#" class="hover:underline">Tiktok</a>
                    </nav>
                </div>
                <div>
                    <p class="uppercase">Order</p>
                    <p>07445567785<br>order@ovia.co.ke</p>
                </div>
            </div>
        </div>
        <p class="text-center text-xs pb-6">Copyright &copy; {{ date('Y') }} Ovia. All Rights Reserved.</p>
    </footer>

</body>
</html>