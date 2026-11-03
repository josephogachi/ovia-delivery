{{--
  Ovia homepage (Livewire 3 + Tailwind + Alpine)
  Images expected in public/images/ :
    logo.png (green logo)   logo-white.png (footer logo)
    pattern.png (faint repeating OVIA pattern)
    rider.png (delivery rider, transparent PNG)   rooftop.jpg (pool photo)
--}}
<link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    .ovia { font-family: 'Urbanist', ui-sans-serif, system-ui, sans-serif; }
    .ovia-pattern { background-image: url('{{ asset('images/pattern.png') }}'); background-repeat: repeat; background-size: 420px; }
    .no-scrollbar::-webkit-scrollbar { display: none; } .no-scrollbar { scrollbar-width: none; }
</style>

<div class="ovia text-[#0b3d1e] bg-white overflow-x-hidden" x-data="{ menu: false }">

    {{-- ============ HEADER + HERO ============ --}}
    <header class="relative overflow-hidden">
        {{-- green circle (desktop) --}}
        <div class="hidden md:block absolute -top-[12%] left-[56%] w-[78vw] max-w-[1000px] aspect-square rounded-full bg-[#0b3d1e]"></div>

        {{-- nav --}}
        <nav class="relative z-20 max-w-7xl mx-auto px-5 lg:px-8 py-5 flex items-center justify-between">
            <div class="flex items-center gap-10">
                <a href="/"><img src="{{ asset('images/logo.png') }}" alt="Ovia" class="h-10 lg:h-12 w-auto"></a>
                <div class="hidden md:flex gap-8 text-[#9a521c] font-medium">
                    <a href="/" class="hover:text-[#0b3d1e]">Home</a>
                    <a href="/menu" class="hover:text-[#0b3d1e]">Menu</a>
                    <a href="/services" class="hover:text-[#0b3d1e]">Service</a>
                    <a href="/order" class="hover:text-[#0b3d1e]">Order</a>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <a href="/account" aria-label="Account" class="text-[#0b3d1e] md:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                </a>
                <button class="md:hidden text-[#0b3d1e]" @click="menu = !menu" aria-label="Toggle menu">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </nav>
        <div x-show="menu" x-cloak x-transition class="md:hidden relative z-20 px-5 pb-4 flex flex-col gap-3 text-[#9a521c] font-medium">
            <a href="/">Home</a><a href="/menu">Menu</a><a href="/services">Service</a><a href="/order">Order</a>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 lg:px-8 pb-10 md:pb-14 grid md:grid-cols-2 gap-8 items-center">
            {{-- left --}}
            <div class="md:pr-6">
                <h1 class="text-[#9a521c] text-5xl lg:text-6xl leading-[1.05]">
                    <span class="font-extrabold block">Order your</span>
                    <span class="font-normal block">Favorite Foods</span>
                </h1>

                <form action="/menu" method="GET" class="mt-8 max-w-md relative">
                    <input type="text" name="location" placeholder="Search your location..."
                           class="w-full h-14 rounded-full border-2 border-[#0b3d1e] bg-white pl-6 pr-16 text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#9a521c]">
                    <button class="absolute right-2 top-2 w-10 h-10 rounded-full bg-[#0b3d1e] text-white grid place-items-center" aria-label="Search">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>

                <p class="mt-6 text-[#9a521c] text-sm max-w-sm">Place your food order from your Home and get a delivery at your door in less than 30 mins</p>

                {{-- category chips --}}
                <div class="mt-8 flex gap-4 overflow-x-auto no-scrollbar pb-2">
                    @foreach($categories->take(6) as $cat)
                        <a href="/menu?category={{ $cat->id }}" class="shrink-0 flex flex-col items-center gap-1 w-16">
                            <span class="w-14 h-14 rounded-full border-2 border-[#9a521c] overflow-hidden bg-[#f4ece4] grid place-items-center font-bold">
                                @if($cat->image)
                                    <img src="{{ asset('storage/'.$cat->image) }}" alt="{{ $cat->name }}" class="w-full h-full object-cover">
                                @else {{ substr($cat->name,0,1) }} @endif
                            </span>
                            <span class="text-[11px] font-bold text-[#9a521c] text-center leading-tight">{{ $cat->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- right: random items --}}
            <div class="relative h-[430px] sm:h-[500px] md:h-[540px] rounded-[2.5rem] md:rounded-none bg-[#0b3d1e] md:bg-transparent overflow-hidden md:overflow-visible">
                @if($heroPizza)
                    <div class="absolute left-1/2 -translate-x-[62%] md:-translate-x-[70%] top-6 md:top-4 w-[240px] sm:w-[290px] lg:w-[340px]">
                        <img src="{{ asset('storage/'.$heroPizza->image) }}" alt="{{ $heroPizza->name }}"
                             class="w-full aspect-square object-cover rounded-full shadow-2xl relative z-10">
                        <div class="relative z-0 -mt-12 pt-14 pb-3 px-4 bg-[#9a521c] text-white rounded-b-2xl w-[78%] mx-auto">
                            <div class="flex justify-between items-baseline">
                                <span class="text-xl truncate pr-2">{{ $heroPizza->name }}</span>
                                <span class="text-xs shrink-0">★ {{ $heroPizza->rating ?? '4.8' }}</span>
                            </div>
                            <div class="flex justify-between items-center mt-1">
                                <span class="text-xs">Ksh.{{ number_format($heroPizza->active_price ?? $heroPizza->price, 0) }}</span>
                                <button wire:click="addToCart({{ $heroPizza->id }})" class="bg-black text-white text-xs px-4 py-1.5 rounded-full active:scale-95 transition">Order</button>
                            </div>
                        </div>
                    </div>
                @endif

                @if($heroBurger)
                    <div class="absolute right-[-30px] sm:right-0 md:right-[-60px] lg:right-[-90px] top-[190px] sm:top-[150px] md:top-[90px] w-[170px] sm:w-[190px] lg:w-[220px]">
                        <img src="{{ asset('storage/'.$heroBurger->image) }}" alt="{{ $heroBurger->name }}"
                             class="w-full aspect-[4/3] object-cover rounded-3xl shadow-2xl relative z-10">
                        <div class="relative z-0 -mt-6 pt-8 pb-2 px-3 bg-[#9a521c] text-white rounded-b-2xl w-[82%] mx-auto">
                            <div class="flex justify-between text-xs"><span class="truncate pr-1">{{ $heroBurger->name }}</span><span>★ {{ $heroBurger->rating ?? '4.8' }}</span></div>
                            <div class="flex justify-between items-center mt-1">
                                <span class="text-[10px]">Ksh.{{ number_format($heroBurger->active_price ?? $heroBurger->price, 0) }}</span>
                                <button wire:click="addToCart({{ $heroBurger->id }})" class="bg-black text-white text-[10px] px-3 py-1 rounded-full active:scale-95 transition">Order</button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </header>

    {{-- ============ PROMOTIONS SLIDER ============ --}}
    @if($promotions->count())
    <section class="ovia-pattern border-y border-gray-100 py-3" aria-label="Active offers"
        x-data="{
            t: null,
            go() {
                const el = this.$refs.track;
                const step = el.firstElementChild.offsetWidth + 16;
                if (el.scrollLeft + el.clientWidth >= el.scrollWidth - 4) el.scrollTo({left: 0, behavior: 'smooth'});
                else el.scrollBy({left: step, behavior: 'smooth'});
            },
            start() { if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return; this.stop(); this.t = setInterval(() => this.go(), 3500); },
            stop() { clearInterval(this.t); }
        }"
        x-init="start()" @mouseenter="stop()" @mouseleave="start()" @touchstart.passive="stop()" @touchend.passive="start()">
        <div x-ref="track" class="flex gap-4 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth px-3">
            @foreach($promotions as $promo)
                <a href="/promotions/{{ $promo->id }}" wire:navigate class="snap-start shrink-0 w-[85%] sm:w-[48%] lg:w-[32%] h-44 sm:h-52 lg:h-56 rounded-2xl overflow-hidden shadow-lg bg-[#9a521c] relative">
                    @if($promo->image)
                        <img src="{{ asset('storage/'.$promo->image) }}" alt="{{ $promo->title ?? $promo->name ?? 'Promotion' }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full grid place-items-center text-white text-2xl font-extrabold px-6 text-center">{{ $promo->title ?? $promo->name }}</div>
                    @endif
                </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ============ BROWSE CATEGORIES ============ --}}
    <section class="max-w-5xl mx-auto px-5 py-12 md:py-14">
        <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-8">Browse Menu Categories</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @forelse($categories as $cat)
                <a href="/menu?category={{ $cat->id }}" class="bg-white border border-[#c9a27e] rounded-xl shadow-md hover:shadow-lg transition p-3 flex flex-col items-center justify-end h-40 sm:h-44">
                    <div class="flex-1 w-full grid place-items-center overflow-hidden">
                        @if($cat->image)
                            <img src="{{ asset('storage/'.$cat->image) }}" alt="{{ $cat->name }}" class="max-h-24 sm:max-h-28 object-contain">
                        @else
                            <span class="w-16 h-16 rounded-full bg-[#f4ece4] grid place-items-center text-2xl font-bold">{{ substr($cat->name,0,1) }}</span>
                        @endif
                    </div>
                    <span class="font-bold mt-2">{{ $cat->name }}</span>
                </a>
            @empty
                <p class="col-span-full text-center text-gray-500">No categories available yet.</p>
            @endforelse
        </div>
        <div class="text-center mt-8"><a href="/menu" class="font-bold hover:underline underline-offset-4">View Menu</a></div>
    </section>

    {{-- ============ DELIVERY BANNER ============ --}}
    <section class="ovia-pattern relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-5 lg:px-8 grid md:grid-cols-2 items-center">
            <div class="py-10 md:py-16 relative z-10">
                <img src="{{ asset('images/logo.png') }}" alt="Ovia" class="w-64 sm:w-80 lg:w-96 max-w-full">
                <p class="text-2xl sm:text-3xl font-extrabold mt-3">Straight to your Door..</p>
                <form action="/menu" method="GET" class="mt-6 max-w-md relative">
                    <input type="text" name="location" placeholder="Search your location.."
                           class="w-full h-12 rounded-full border-2 border-[#0b3d1e] bg-white pl-5 pr-14 focus:outline-none focus:ring-2 focus:ring-[#9a521c]">
                    <button class="absolute right-1.5 top-1.5 w-9 h-9 rounded-full bg-[#0b3d1e] text-white grid place-items-center" aria-label="Search">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>
            </div>
            <div class="flex justify-center md:justify-end items-end self-end">
                <img src="{{ asset('images/rider.png') }}" alt="Ovia delivery rider" class="w-full max-w-md md:max-w-none md:w-[110%] object-contain" loading="lazy">
            </div>
        </div>
    </section>

    {{-- ============ ROOFTOP POOL ============ --}}
    <section class="relative">
        <div class="md:ml-[30%] h-64 sm:h-80 md:h-[22rem] bg-cover bg-center"
             style="background-image:url('{{ asset('images/rooftop.jpg') }}')"></div>
        <div class="absolute left-0 md:left-[9%] top-1/2 -translate-y-1/2 bg-[#0b3d1e] text-white px-6 sm:px-8 py-8 sm:py-10 w-[70%] md:w-[34%]">
            <h2 class="text-2xl sm:text-3xl font-extrabold uppercase leading-tight">Roof top swimming pool Burch</h2>
        </div>
    </section>

    {{-- ============ FOOTER ============ --}}
    <footer class="bg-[#9a521c] text-white mt-0">
        <div class="max-w-7xl mx-auto px-5 lg:px-10 py-14 grid gap-10 md:grid-cols-3 text-sm md:text-base">
            <div>
                <img src="{{ asset('images/logo-white.png') }}" alt="Ovia" class="w-56 mb-10">
                <p class="uppercase">Open to take your orders<br>every day</p>
                <p class="uppercase mt-3">Feedback or queries:<br><span class="normal-case">info@ovia.co.ke</span></p>
            </div>
            <div class="space-y-8">
                <div><p class="uppercase">Address</p><p>Chania Avenue Kilimani off<br>Ngong Road</p></div>
                <div>
                    <p class="uppercase">Quick links:</p>
                    <ul>
                        <li><a href="/menu.pdf" class="hover:underline">Download Menu</a></li>
                        <li><a href="/privacy" class="hover:underline">Privacy Policy</a></li>
                        <li><a href="/cookies" class="hover:underline">Cookies Settings</a></li>
                        <li><a href="/about" class="hover:underline">About us</a></li>
                        <li><a href="/services" class="hover:underline">Services</a></li>
                    </ul>
                </div>
            </div>
            <div class="space-y-8">
                <div><p class="uppercase">Follow us on</p>
                    <ul><li><a href="#" class="hover:underline">Facebook</a></li><li><a href="#" class="hover:underline">Instagram</a></li><li><a href="#" class="hover:underline">Tiktok</a></li></ul>
                </div>
                <div><p class="uppercase">Order</p><p>07445567783<br>orders@ovia.co.ke</p></div>
            </div>
        </div>
        <p class="text-center text-xs pb-6">Copyright © {{ date('Y') }} Ovia. All Rights Reserved.</p>
    </footer>
</div>