<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Ovia - Straight to your Door' }}</title>
    
    <!-- Vite for Tailwind CSS v4 and JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- GSAP for Micro-animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
</head>
<body class="bg-[#faf9f6] font-sans text-gray-900 antialiased flex flex-col min-h-screen">
    
    <!-- Main Navigation -->
    <header class="w-full sticky top-0 z-50 bg-[#faf9f6]/90 backdrop-blur-md border-b border-gray-200 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="/" class="text-3xl font-bold text-green-900 tracking-tight flex items-center gap-2">
                <svg class="w-8 h-8 text-amber-600" fill="currentColor" viewBox="0 0 24 24"><path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.88 3.75 3.97V22h2.5v-9.03C11.34 12.88 13 11.12 13 9V2h-2v7zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4z"/></svg>
                OVIA
            </a>
            
            <!-- Desktop Links -->
            <nav class="hidden md:flex gap-8 text-sm font-bold text-gray-700">
                <a href="/" class="hover:text-amber-600 transition-colors">Home</a>
                <a href="/promotions" class="hover:text-amber-600 transition-colors">Offers</a>
                <a href="/#menu" class="hover:text-amber-600 transition-colors">Menu</a>
            </nav>
            
            <!-- Cart & User Actions -->
            <div class="flex items-center gap-4">
                <a href="/checkout" class="relative p-2 text-green-900 hover:text-amber-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <!-- Session cart count badge can be injected here dynamically -->
                </a>
                <a href="/admin" class="hidden md:block bg-green-900 text-white px-4 py-2 rounded-full text-sm font-bold hover:bg-green-800 transition-colors">
                    Login
                </a>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-amber-900 text-white mt-12 border-t-8 border-green-900">
        <div class="max-w-6xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Brand -->
            <div class="md:col-span-2">
                <a href="/" class="text-4xl font-bold flex items-center gap-2 mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.88 3.75 3.97V22h2.5v-9.03C11.34 12.88 13 11.12 13 9V2h-2v7zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4z"/></svg>
                    OVIA
                </a>
                <p class="text-amber-200 text-sm max-w-sm mb-6">Straight to your Door.. Place your food order from your Home and get a delivery at your door in less than 30 mins[cite: 1, 2].</p>
                <div class="text-sm">
                    <p class="font-bold text-white mb-1">OPEN TO TAKE YOUR ORDERS</p>
                    <p class="text-amber-200">EVERY DAY</p>
                </div>
            </div>
            
            <!-- Address & Contact -->
            <div>
                <h4 class="font-bold text-lg mb-4 text-white">ADDRESS</h4>
                <p class="text-sm text-amber-200 mb-6">Highlands Suites<br>Chania Avenue, Kilimani<br>Nairobi, Kenya</p>
                
                <h4 class="font-bold text-lg mb-4 text-white">ORDER</h4>
                <p class="text-sm text-amber-200">07445567785<br>order@ovia.co.ke</p>
            </div>
            
            <!-- Links -->
            <div>
                <h4 class="font-bold text-lg mb-4 text-white">QUICK LINKS</h4>
                <nav class="flex flex-col gap-2 text-sm text-amber-200">
                    <a href="#" class="hover:text-white transition-colors">Download Menu</a>
                    <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition-colors">Cookies Settings</a>
                    <a href="#" class="hover:text-white transition-colors">About us</a>
                    <a href="#" class="hover:text-white transition-colors">Services</a>
                </nav>
            </div>
        </div>
        
        <div class="border-t border-amber-800 py-6 text-center text-xs text-amber-400">
            <p>Copyright &copy; {{ date('Y') }} Ovia. All Rights Reserved[cite: 1, 2].</p>
        </div>
    </footer>

</body>
</html>