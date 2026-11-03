{{--
  Ovia homepage content only (header & footer live in components/layouts/app.blade.php)
  Images expected in public/images/: pattern.png, logo.png, rider.png, rooftop.jpg
--}}
<div class="text-[#0b3d1e] bg-white overflow-x-hidden">
    <style>
        .ovia-pattern { background-image: url('{{ asset('images/pattern.jpg') }}'); background-repeat: repeat; background-size: 420px; }
        .no-scrollbar::-webkit-scrollbar { display: none; } .no-scrollbar { scrollbar-width: none; }
    </style>

    {{-- ============ HERO ============ --}}
    <section class="relative overflow-hidden">
        {{-- green circle (desktop) --}}
        <div class="hidden md:block absolute -top-[25%] left-[56%] w-[78vw] max-w-[1000px] aspect-square rounded-full bg-[#0b3d1e]"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 lg:px-8 py-8 md:py-14 grid md:grid-cols-2 gap-8 items-center">
            {{-- left --}}
            <div class="md:pr-6">
                <h1 class="text-[#9a521c] text-5xl lg:text-6xl leading-[1.05]">
                    <span class="font-extrabold block">Order your</span>
                    <span class="font-normal block">Favorite Foods</span>
                </h1>

                <form action="/#menu" method="GET" class="mt-8 max-w-md relative">
                    <input type="text" name="location" placeholder="Search your location..."
                           class="w-full h-14 rounded-full border-2 border-[#0b3d1e] bg-white pl-6 pr-16 text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#9a521c]">
                    <button class="absolute right-2 top-2 w-10 h-10 rounded-full bg-[#0b3d1e] text-white grid place-items-center" aria-label="Search">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>

                <p class="mt-6 text-[#9a521c] text-sm max-w-sm">Place your food order from your Home and get a delivery at your door in less than 30 mins</p>

                <div class="mt-8 flex gap-4 overflow-x-auto no-scrollbar pb-2">
                    @foreach($categories->take(6) as $cat)
                        <a href="/#menu" class="shrink-0 flex flex-col items-center gap-1 w-16">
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

            {{-- right: rotating "wheel" of random menu items --}}
            @if(count($heroData))
            <div wire:ignore
                 class="relative h-[440px] sm:h-[500px] md:h-[540px] rounded-[2.5rem] md:rounded-none bg-[#0b3d1e] md:bg-transparent overflow-hidden md:overflow-visible"
                 x-data="{
                    items: @js($heroData),
                    i: 0,
                    t: null,
                    n() { return this.items.length; },
                    rel(k) { return (k - this.i + this.n()) % this.n(); },
                    pos(k) {
                        const r = this.rel(k), n = this.n();
                        let s;
                        if (r === 0) s = { x: 0,   y: 0,   sc: 1,    o: 1,   z: 30 };      // active: big
                        else if (r === 1) s = { x: 68,  y: 24,  sc: 0.55, o: 0.95, z: 20 };  // next: smaller, lower right
                        else if (r === 2 && n > 3) s = { x: 112, y: 54, sc: 0.33, o: 0.6, z: 10 };
                        else if (r === n - 1) s = { x: -70, y: -18, sc: 0.45, o: 0, z: 5 };   // previous: shrinks away
                        else s = { x: 130, y: 70, sc: 0.2, o: 0, z: 1 };
                        return 'transform: translate(' + s.x + '%, ' + s.y + '%) scale(' + s.sc + '); opacity: ' + s.o + '; z-index: ' + s.z;
                    },
                    next() { this.i = (this.i + 1) % this.n(); },
                    start() {
                        if (this.n() < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                        this.stop();
                        this.t = setInterval(() => this.next(), 3200);
                    },
                    stop() { clearInterval(this.t); }
                 }"
                 x-init="start()" @mouseenter="stop()" @mouseleave="start()">

                <template x-for="(item, k) in items" :key="item.id">
                    <div class="absolute left-[8%] md:left-0 top-5 w-[60%] sm:w-[260px] md:w-[300px] lg:w-[340px] transition-[transform,opacity] duration-[1000ms] ease-[cubic-bezier(.65,0,.35,1)] will-change-transform"
                         :style="pos(k)">
                        <img :src="item.image" :alt="item.name" class="relative z-10 w-full aspect-square object-cover rounded-full shadow-2xl">
                        <div class="relative -mt-12 pt-14 pb-3 px-4 bg-[#9a521c] text-white rounded-b-2xl w-[78%] mx-auto transition-opacity duration-500"
                             :class="rel(k) === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none'">
                            <div class="flex justify-between items-baseline">
                                <span class="text-lg lg:text-xl truncate pr-2" x-text="item.name"></span>
                                <span class="text-xs shrink-0">★ <span x-text="item.rating"></span></span>
                            </div>
                            <div class="flex justify-between items-center mt-1">
                                <span class="text-xs">Ksh.<span x-text="item.price"></span></span>
                                <button @click="$wire.addToCart(item.id)" class="bg-black text-white text-xs px-4 py-1.5 rounded-full active:scale-95 transition">Order</button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
            @endif
        </div>
    </section>

    {{-- ============ PROMOTIONS SLIDER (media only, no heading) ============ --}}
    @if(count($promotions))
    <section class="ovia-pattern border-y border-gray-100 py-3" aria-label="Active offers"
        x-data="{
            t: null,
            go() {
                const el = this.$refs.track;
                const step = el.firstElementChild.offsetWidth + 16;
                if (el.scrollLeft + el.clientWidth >= el.scrollWidth - 4) el.scrollTo({ left: 0, behavior: 'smooth' });
                else el.scrollBy({ left: step, behavior: 'smooth' });
            },
            start() { if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return; this.stop(); this.t = setInterval(() => this.go(), 3500); },
            stop() { clearInterval(this.t); }
        }"
        x-init="start()" @mouseenter="stop()" @mouseleave="start()" @touchstart.passive="stop()" @touchend.passive="start()">
        <div x-ref="track" class="flex gap-4 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth px-3">
            @foreach($promotions as $promo)
                <a href="/promotions/{{ $promo['id'] }}" wire:navigate aria-label="{{ $promo['title'] }}"
                   class="snap-start shrink-0 w-[85%] sm:w-[48%] lg:w-[32%] h-44 sm:h-52 lg:h-56 rounded-2xl overflow-hidden shadow-lg bg-[#9a521c]">
                    @if($promo['url'] && $promo['video'])
                        <video src="{{ $promo['url'] }}" class="w-full h-full object-cover" autoplay muted loop playsinline preload="metadata"></video>
                    @elseif($promo['url'])
                        <img src="{{ $promo['url'] }}" alt="{{ $promo['title'] }}" class="w-full h-full object-cover" loading="lazy">
                    @endif
                </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ============ BROWSE CATEGORIES ============ --}}
    <section id="menu" class="max-w-5xl mx-auto px-5 py-12 md:py-14 scroll-mt-20">
        <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-8">Browse Menu Categories</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @forelse($categories as $cat)
                <a href="/#menu" class="bg-white border border-[#c9a27e] rounded-xl shadow-md hover:shadow-lg transition p-3 flex flex-col items-center justify-end h-40 sm:h-44">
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
        <div class="text-center mt-8"><a href="/#menu" class="font-bold hover:underline underline-offset-4">View Menu</a></div>
    </section>

    {{-- ============ DELIVERY BANNER ============ --}}
    <section id="delivery" class="ovia-pattern relative overflow-hidden scroll-mt-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-8 grid md:grid-cols-2 items-center">
            <div class="py-10 md:py-16 relative z-10">
                <img src="{{ asset('images/logo.png') }}" alt="Ovia" class="w-64 sm:w-80 lg:w-96 max-w-full">
                <p class="text-2xl sm:text-3xl font-extrabold mt-3">Straight to your Door..</p>
                <form action="/#menu" method="GET" class="mt-6 max-w-md relative">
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
</div>