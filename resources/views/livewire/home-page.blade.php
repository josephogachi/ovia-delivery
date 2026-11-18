{{--
  Ovia homepage content (header & footer live in components/layouts/app.blade.php)
  Images in public/images/: logo.png, pattern.jpg, restaurant.jpg, rider.png, rooftop.jpg
--}}
<div class="bg-white text-[#0b3d1e] overflow-x-hidden"
     x-data
     x-init="const io = new IntersectionObserver((es) => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { threshold: .15 });
             $el.querySelectorAll('.rv').forEach(el => io.observe(el));">
    <style>
        .ovia-pattern { background-image: url('{{ asset('images/pattern.jpg') }}'); background-repeat: repeat; background-size: 420px; }
        .no-scrollbar::-webkit-scrollbar { display: none; } .no-scrollbar { scrollbar-width: none; }
        .rv { opacity: 0; transform: translateY(28px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1); }
        .rv-r { transform: translateX(70px); }
        .rv.in { opacity: 1; transform: none; }
        .stroke-text { color: transparent; -webkit-text-stroke: 2px rgba(255,255,255,.16); }
        @keyframes rise { from { opacity: 0; transform: translateY(46px) } to { opacity: 1; transform: none } }
        @keyframes spin-slow { to { transform: rotate(360deg) } }
        @keyframes marquee { to { transform: translateX(-50%) } }
        @keyframes wobble { 0%,100% { transform: rotate(-12deg) scale(1) } 50% { transform: rotate(-5deg) scale(1.07) } }
        @keyframes ring { from { stroke-dashoffset: 126 } to { stroke-dashoffset: 0 } }
        .rise { animation: rise .9s cubic-bezier(.2,.8,.2,1) both; }
        @media (prefers-reduced-motion: reduce) { .rv { opacity: 1; transform: none; } * { animation: none !important; } }
    </style>

    {{-- ===================== HERO ===================== --}}
    <section class="relative isolate overflow-hidden bg-[#0b3d1e] text-[#fbf3e4] rounded-b-[2.5rem] md:rounded-b-[5rem] pb-20 md:pb-28">
        {{-- restaurant photo + warm glow --}}
        <div class="absolute inset-0 -z-10" style="background: linear-gradient(rgba(11,61,30,.9), rgba(11,61,30,.96)), url('{{ asset('images/restaurant.jpg') }}') center/cover no-repeat, #0b3d1e;"></div>
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_78%_38%,rgba(245,165,36,.30),transparent_55%)]"></div>

        <div class="max-w-7xl mx-auto px-5 lg:px-8 pt-10 lg:pt-14 grid lg:grid-cols-[1.05fr_.95fr] gap-14 lg:gap-6 items-center">

            {{-- ---------- copy ---------- --}}
            <div class="relative z-10">
                <p class="rise inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur px-4 py-1.5 text-xs sm:text-sm font-semibold tracking-wide" style="animation-delay:.05s">
                    <span class="relative flex h-2.5 w-2.5"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-75"></span><span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-amber-400"></span></span>
                    Open every day &middot; Kilimani, Nairobi
                </p>

                <h1 class="mt-5 font-extrabold leading-[.88] tracking-tight">
                    <span class="rise block text-2xl sm:text-3xl font-medium text-[#f1d9b5]" style="animation-delay:.15s">Order your</span>
                    <span class="rise block text-[clamp(3.6rem,11vw,8.5rem)] uppercase" style="animation-delay:.25s">Favorite</span>
                    <span class="rise block text-[clamp(3.6rem,11vw,8.5rem)] uppercase text-[#f5a524]" style="animation-delay:.35s">
                        Foods<svg class="inline-block w-[.9em] h-[.5em] ml-2 -mb-1" viewBox="0 0 60 30" fill="none" stroke="#f5a524" stroke-width="5" stroke-linecap="round"><path d="M3 20 Q15 2 30 16 T57 10"/></svg>
                    </span>
                </h1>

                <p class="rise mt-6 max-w-md text-base sm:text-lg text-[#f1d9b5]" style="animation-delay:.45s">Place your food order from your home and get it at your door in less than 30 mins.</p>

                <form action="/#menu" method="GET" class="rise mt-8 max-w-lg flex items-center bg-[#fbf3e4] rounded-full p-1.5 shadow-2xl shadow-black/30" style="animation-delay:.55s">
                    <svg class="w-5 h-5 ml-4 shrink-0 text-[#9a521c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11a7 7 0 1114 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    <input type="text" name="location" placeholder="Where should we deliver?" class="min-w-0 flex-1 bg-transparent px-3 py-3 text-[#0b3d1e] placeholder:text-[#0b3d1e]/50 focus:outline-none">
                    <button class="shrink-0 rounded-full bg-[#9a521c] hover:bg-[#b4612a] text-white font-bold px-6 py-3 transition active:scale-95">Find food</button>
                </form>

                <div class="rise mt-7 flex flex-wrap gap-x-6 gap-y-2 text-sm font-semibold text-[#f1d9b5]" style="animation-delay:.65s">
                    <span>&#9201; Under 30 mins</span><span>&#128293; Served hot</span>
                    <a href="/promotions" class="underline underline-offset-4 decoration-amber-400 hover:text-white">See today's offers &rarr;</a>
                </div>
            </div>

            {{-- ---------- stage: spinning plates ---------- --}}
            <div wire:ignore class="relative z-10 mx-auto w-[min(88vw,540px)]"
                 x-data="{
                    items: @js($heroData), i: 0, t: null, mx: 0, my: 0, sx: 0,
                    n() { return this.items.length; },
                    cur() { return this.items[this.i] || {}; },
                    init() { this.restart(); },
                    restart() {
                        clearTimeout(this.t);
                        if (this.n() < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                        this.t = setTimeout(() => this.go((this.i + 1) % this.n()), 4500);
                    },
                    go(k) { this.i = k; this.restart(); },
                    st(k) {
                        const n = this.n();
                        if (k === this.i) return 'opacity-100 scale-100 rotate-0 translate-x-0';
                        if (k === (this.i + n - 1) % n) return 'opacity-0 scale-50 -rotate-[140deg] -translate-x-1/3';
                        return 'opacity-0 scale-50 rotate-[140deg] translate-x-1/3';
                    },
                    tilt(e) {
                        const r = this.$refs.stage.getBoundingClientRect();
                        this.mx = ((e.clientX - r.left) / r.width - .5) * 18;
                        this.my = ((e.clientY - r.top) / r.height - .5) * 18;
                    }
                 }"
                 @touchstart.passive="sx = $event.touches[0].clientX"
                 @touchend.passive="const d = $event.changedTouches[0].clientX - sx; if (Math.abs(d) > 40 && n() > 1) go((i + (d < 0 ? 1 : n() - 1)) % n())">

                <div x-ref="stage" class="relative aspect-square" @pointermove="tilt($event)" @pointerleave="mx = 0; my = 0">

                    {{-- ghost dish name behind the plate --}}
                    <template x-for="(item, k) in items" :key="'g' + item.id">
                        <div class="stroke-text absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[150%] text-center whitespace-nowrap font-extrabold uppercase text-[clamp(3.5rem,15vw,9rem)] leading-none transition-all duration-700 pointer-events-none"
                             :class="k === i ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" x-text="item.name"></div>
                    </template>

                    {{-- discs --}}
                    <div class="absolute inset-[9%] rounded-full bg-[#f5a524] translate-x-[3%] translate-y-[3%] transition-transform duration-300" :style="'transform: translate(' + (mx * -.6) + 'px,' + (my * -.6) + 'px)'"></div>
                    <div class="absolute inset-[4%] rounded-full border-2 border-dashed border-white/25"></div>

                    {{-- rotating text ring --}}
                    <svg class="absolute inset-0 w-full h-full animate-[spin-slow_26s_linear_infinite]" viewBox="0 0 200 200" aria-hidden="true">
                        <defs><path id="ovia-ring" d="M100,100 m-93,0 a93,93 0 1,1 186,0 a93,93 0 1,1 -186,0"/></defs>
                        <text fill="#fbf3e4" fill-opacity=".75" font-size="8.5" font-weight="700" letter-spacing="2"><textPath href="#ovia-ring" textLength="580" lengthAdjust="spacing">ORDER NOW ✦ FRESH &amp; HOT ✦ AT YOUR DOOR IN 30 MINS ✦ OVIA ✦</textPath></text>
                    </svg>

                    {{-- the plates --}}
                    <div class="absolute inset-[13%] transition-transform duration-300 ease-out" :style="'transform: translate(' + mx + 'px,' + my + 'px)'">
                        <template x-for="(item, k) in items" :key="item.id">
                            <img :src="item.image" :alt="item.name"
                                 class="absolute inset-0 h-full w-full rounded-full object-cover shadow-[0_30px_60px_rgba(0,0,0,.5)] ring-8 ring-white/10 transition-all duration-[900ms] ease-[cubic-bezier(.2,.8,.2,1)]"
                                 :class="st(k)">
                        </template>
                    </div>

                    {{-- price sticker --}}
                    <div class="absolute -top-1 right-0 sm:right-2 z-30 w-24 sm:w-32 text-[#0b3d1e] animate-[wobble_4s_ease-in-out_infinite]" x-show="n() > 0">
                        <svg viewBox="0 0 100 100" class="w-full drop-shadow-lg"><polygon points="100.0,50.0 92.2,58.4 96.2,69.1 85.8,73.9 85.4,85.4 73.9,85.8 69.1,96.2 58.4,92.2 50.0,100.0 41.6,92.2 30.9,96.2 26.1,85.8 14.6,85.4 14.2,73.9 3.8,69.1 7.8,58.4 0.0,50.0 7.8,41.6 3.8,30.9 14.2,26.1 14.6,14.6 26.1,14.2 30.9,3.8 41.6,7.8 50.0,0.0 58.4,7.8 69.1,3.8 73.9,14.2 85.4,14.6 85.8,26.1 96.2,30.9 92.2,41.6" fill="#fbf3e4"/></svg>
                        <div class="absolute inset-0 grid place-content-center text-center leading-none">
                            <span class="text-[9px] sm:text-[11px] font-bold tracking-widest" x-text="cur().old ? 'OFFER' : 'ONLY'"></span>
                            <span class="font-extrabold text-sm sm:text-xl mt-0.5">Ksh.<span x-text="cur().price"></span></span>
                            <span class="text-[9px] sm:text-xs line-through opacity-60" x-show="cur().old" x-text="cur().old ? 'Ksh.' + cur().old : ''"></span>
                        </div>
                    </div>

                    {{-- rating chip --}}
                    <div class="absolute left-0 bottom-[20%] z-30 rounded-full bg-white/15 backdrop-blur px-3 py-1.5 text-xs sm:text-sm font-bold" x-show="n() > 0">★ <span x-text="cur().rating"></span></div>
                </div>

                {{-- info bar --}}
                <div class="relative z-30 -mt-3 flex items-center justify-between gap-3 rounded-3xl bg-white/10 backdrop-blur-md border border-white/15 px-5 py-3" x-show="n() > 0">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-widest text-amber-300" x-text="cur().cat"></p>
                        <p class="truncate text-lg sm:text-xl font-bold" x-text="cur().name"></p>
                    </div>
                    <button @click="$wire.addToCart(cur().id)" class="shrink-0 rounded-full bg-[#f5a524] hover:bg-amber-300 text-[#0b3d1e] font-extrabold px-5 py-2.5 transition active:scale-95">Order now</button>
                </div>

                {{-- thumbnails with countdown ring --}}
                <div class="mt-4 flex justify-center gap-3" x-show="n() > 1">
                    <template x-for="(item, k) in items" :key="'t' + item.id">
                        <button @click="go(k)" class="relative h-14 w-14 rounded-full transition duration-500" :class="k === i ? 'scale-110' : 'opacity-60 hover:opacity-100 scale-90'" :aria-label="item.name">
                            <img :src="item.image" alt="" class="absolute inset-[5px] h-[calc(100%-10px)] w-[calc(100%-10px)] rounded-full object-cover">
                            <svg viewBox="0 0 44 44" class="absolute inset-0 -rotate-90">
                                <circle cx="22" cy="22" r="20" fill="none" stroke="rgba(255,255,255,.25)" stroke-width="2"/>
                                <template x-if="k === i"><circle cx="22" cy="22" r="20" fill="none" stroke="#f5a524" stroke-width="3" stroke-linecap="round" stroke-dasharray="126" style="animation: ring 4.5s linear forwards"/></template>
                            </svg>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== TICKER ===================== --}}
    @php
        $words = $categories->pluck('name')->filter()->values();
        if ($words->isEmpty()) { $words = collect(['Pizza', 'Burgers', 'Sea Food', 'Meat', 'Drinks']); }
        $loop4 = $words->concat($words)->concat($words)->concat($words);
    @endphp
    <div class="relative z-20 -mt-12 md:-mt-16 overflow-hidden py-8" aria-hidden="true">
        <div class="-rotate-[1.5deg] scale-105 bg-[#9a521c] text-[#fbf3e4] shadow-xl py-3 md:py-4">
            <div class="flex w-max animate-[marquee_32s_linear_infinite]">
                @for($r = 0; $r < 2; $r++)
                    <div class="flex shrink-0 items-center">
                        @foreach($loop4 as $w)
                            <span class="px-5 text-xl md:text-3xl font-extrabold uppercase tracking-wide whitespace-nowrap">{{ $w }}</span>
                            <span class="text-amber-300 text-xl md:text-2xl">✦</span>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>

    {{-- ===================== PROMOTIONS (media only) ===================== --}}
    @if(count($promotions))
    <section class="ovia-pattern border-y border-gray-100 py-4 rv" aria-label="Active offers"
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
        <div x-ref="track" class="flex gap-4 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth px-4">
            @foreach($promotions as $promo)
                <a href="/promotions/{{ $promo['id'] }}" wire:navigate aria-label="{{ $promo['title'] }}"
                   class="group snap-start shrink-0 w-[85%] sm:w-[48%] lg:w-[32%] h-44 sm:h-52 lg:h-60 rounded-3xl overflow-hidden shadow-lg bg-[#9a521c] hover:-translate-y-1 hover:shadow-2xl transition duration-300">
                    @if($promo['url'] && $promo['video'])
                        <video src="{{ $promo['url'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" autoplay muted loop playsinline preload="metadata"></video>
                    @elseif($promo['url'])
                        <img src="{{ $promo['url'] }}" alt="{{ $promo['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" loading="lazy">
                    @endif
                </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===================== CATEGORIES ===================== --}}
    <section id="menu" class="max-w-6xl mx-auto px-5 py-16 md:py-24 scroll-mt-20">
        <div class="rv text-center mb-10 md:mb-14">
            <p class="text-sm font-extrabold uppercase tracking-[.3em] text-[#9a521c]">What are you craving?</p>
            <h2 class="mt-2 text-4xl md:text-6xl font-extrabold tracking-tight">Browse Menu Categories</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @forelse($categories as $cat)
                <div class="rv" style="transition-delay: {{ ($loop->index % 4) * 90 }}ms">
                    <a href="/#menu" class="group relative flex h-44 sm:h-52 flex-col items-center justify-end overflow-hidden rounded-3xl border border-[#e3cdb3] bg-white p-3 shadow-sm transition duration-300 hover:-translate-y-2 hover:border-transparent hover:bg-[#0b3d1e] hover:text-white hover:shadow-2xl">
                        <div class="grid w-full flex-1 place-items-center overflow-hidden">
                            @if($cat->image)
                                <img src="{{ asset('storage/'.$cat->image) }}" alt="{{ $cat->name }}" class="max-h-24 sm:max-h-32 object-contain transition duration-500 group-hover:scale-110 group-hover:-rotate-6">
                            @else
                                <span class="grid h-16 w-16 place-items-center rounded-full bg-[#f4ece4] text-2xl font-bold text-[#0b3d1e]">{{ substr($cat->name,0,1) }}</span>
                            @endif
                        </div>
                        <span class="mt-2 font-extrabold">{{ $cat->name }}</span>
                    </a>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-500">No categories available yet.</p>
            @endforelse
        </div>
        <div class="rv mt-10 text-center"><a href="/#menu" class="inline-block rounded-full bg-[#0b3d1e] px-8 py-3 font-bold text-white transition hover:bg-[#9a521c] active:scale-95">View Menu</a></div>
    </section>

    {{-- ===================== DELIVERY ===================== --}}
    <section id="delivery" class="ovia-pattern relative overflow-hidden scroll-mt-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-8 grid md:grid-cols-2 items-center">
            <div class="rv py-12 md:py-20 relative z-10">
                <img src="{{ asset('images/logo.png') }}" alt="Ovia" class="w-64 sm:w-80 lg:w-96 max-w-full">
                <p class="mt-3 text-3xl sm:text-4xl font-extrabold">Straight to your Door..</p>
                <form action="/#menu" method="GET" class="mt-6 max-w-md relative">
                    <input type="text" name="location" placeholder="Search your location.."
                           class="h-12 w-full rounded-full border-2 border-[#0b3d1e] bg-white pl-5 pr-14 focus:outline-none focus:ring-2 focus:ring-[#9a521c]">
                    <button class="absolute right-1.5 top-1.5 grid h-9 w-9 place-items-center rounded-full bg-[#0b3d1e] text-white" aria-label="Search">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>
            </div>
            <div class="rv rv-r flex items-end justify-center self-end md:justify-end">
                <img src="{{ asset('images/rider.png') }}" alt="Ovia delivery rider" class="w-full max-w-md object-contain md:w-[110%] md:max-w-none" loading="lazy">
            </div>
        </div>
    </section>

    {{-- ===================== ROOFTOP POOL ===================== --}}
    <section class="relative rv">
        <div class="h-64 sm:h-80 md:ml-[30%] md:h-[24rem] bg-cover bg-center" style="background-image:url('{{ asset('images/rooftop.jpg') }}')"></div>
        <div class="absolute left-0 top-1/2 w-[70%] -translate-y-1/2 bg-[#0b3d1e] px-6 py-8 text-white sm:px-8 sm:py-10 md:left-[9%] md:w-[34%]">
            <h2 class="text-2xl font-extrabold uppercase leading-tight sm:text-3xl">Roof top swimming pool Burch</h2>
        </div>{{--
  Ovia homepage content (header & footer live in components/layouts/app.blade.php)
  Images in public/images/: logo.png, pattern.jpg, restaurant.jpg, rider.png, rooftop.jpg
--}}
<div class="bg-white text-[#0b3d1e] overflow-x-hidden"
     x-data
     x-init="const io = new IntersectionObserver((es) => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { threshold: .15 });
             $el.querySelectorAll('.rv').forEach(el => io.observe(el));">
    <style>
        .ovia-pattern { background-image: url('{{ asset('images/pattern.jpg') }}'); background-repeat: repeat; background-size: 420px; }
        .no-scrollbar::-webkit-scrollbar { display: none; } .no-scrollbar { scrollbar-width: none; }
        .rv { opacity: 0; transform: translateY(28px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1); }
        .rv-r { transform: translateX(70px); }
        .rv.in { opacity: 1; transform: none; }
        .stroke-text { color: transparent; -webkit-text-stroke: 2px rgba(255,255,255,.16); }
        @keyframes rise { from { opacity: 0; transform: translateY(46px) } to { opacity: 1; transform: none } }
        @keyframes spin-slow { to { transform: rotate(360deg) } }
        @keyframes marquee { to { transform: translateX(-50%) } }
        @keyframes wobble { 0%,100% { transform: rotate(-12deg) scale(1) } 50% { transform: rotate(-5deg) scale(1.07) } }
        @keyframes ring { from { stroke-dashoffset: 126 } to { stroke-dashoffset: 0 } }
        @keyframes roadmove { to { background-position: -44px 0 } }
        .road { background: repeating-linear-gradient(90deg, #0b3d1e 0 24px, transparent 24px 44px); animation: roadmove .8s linear infinite; }
        .rise { animation: rise .9s cubic-bezier(.2,.8,.2,1) both; }
        @media (prefers-reduced-motion: reduce) { .rv { opacity: 1; transform: none; } * { animation: none !important; } }
    </style>

    {{-- ===================== HERO ===================== --}}
    <section class="relative isolate overflow-hidden bg-[#0b3d1e] text-[#fbf3e4] rounded-b-[2.5rem] md:rounded-b-[5rem] pb-20 md:pb-28">
        {{-- restaurant photo + warm glow --}}
        <div class="absolute inset-0 -z-10" style="background: linear-gradient(rgba(11,61,30,.9), rgba(11,61,30,.96)), url('{{ asset('images/restaurant.jpg') }}') center/cover no-repeat, #0b3d1e;"></div>
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_78%_38%,rgba(245,165,36,.30),transparent_55%)]"></div>

        <div class="max-w-7xl mx-auto px-5 lg:px-8 pt-10 lg:pt-14 grid lg:grid-cols-[1.05fr_.95fr] gap-14 lg:gap-6 items-center">

            {{-- ---------- copy ---------- --}}
            <div class="relative z-10">
                <p class="rise inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur px-4 py-1.5 text-xs sm:text-sm font-semibold tracking-wide" style="animation-delay:.05s">
                    <span class="relative flex h-2.5 w-2.5"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-75"></span><span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-amber-400"></span></span>
                    Open every day &middot; Kilimani, Nairobi
                </p>

                <h1 class="mt-5 font-extrabold leading-[.88] tracking-tight">
                    <span class="rise block text-2xl sm:text-3xl font-medium text-[#f1d9b5]" style="animation-delay:.15s">Order your</span>
                    <span class="rise block text-[clamp(3.6rem,11vw,8.5rem)] uppercase" style="animation-delay:.25s">Favorite</span>
                    <span class="rise block text-[clamp(3.6rem,11vw,8.5rem)] uppercase text-[#f5a524]" style="animation-delay:.35s">
                        Foods<svg class="inline-block w-[.9em] h-[.5em] ml-2 -mb-1" viewBox="0 0 60 30" fill="none" stroke="#f5a524" stroke-width="5" stroke-linecap="round"><path d="M3 20 Q15 2 30 16 T57 10"/></svg>
                    </span>
                </h1>

                <p class="rise mt-6 max-w-md text-base sm:text-lg text-[#f1d9b5]" style="animation-delay:.45s">Place your food order from your home and get it at your door in less than 30 mins.</p>

                <form action="/#menu" method="GET" class="rise mt-8 max-w-lg flex items-center bg-[#fbf3e4] rounded-full p-1.5 shadow-2xl shadow-black/30" style="animation-delay:.55s">
                    <svg class="w-5 h-5 ml-4 shrink-0 text-[#9a521c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11a7 7 0 1114 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    <input type="text" name="location" placeholder="Where should we deliver?" class="min-w-0 flex-1 bg-transparent px-3 py-3 text-[#0b3d1e] placeholder:text-[#0b3d1e]/50 focus:outline-none">
                    <button class="shrink-0 rounded-full bg-[#9a521c] hover:bg-[#b4612a] text-white font-bold px-6 py-3 transition active:scale-95">Find food</button>
                </form>

                <div class="rise mt-7 flex flex-wrap gap-x-6 gap-y-2 text-sm font-semibold text-[#f1d9b5]" style="animation-delay:.65s">
                    <span>&#9201; Under 30 mins</span><span>&#128293; Served hot</span>
                    <a href="/promotions" class="underline underline-offset-4 decoration-amber-400 hover:text-white">See today's offers &rarr;</a>
                </div>
            </div>

            {{-- ---------- stage: spinning plates ---------- --}}
            <div wire:ignore class="relative z-10 mx-auto w-[min(88vw,540px)]"
                 x-data="{
                    items: @js($heroData), i: 0, t: null, mx: 0, my: 0, sx: 0,
                    n() { return this.items.length; },
                    cur() { return this.items[this.i] || {}; },
                    init() { this.restart(); },
                    restart() {
                        clearTimeout(this.t);
                        if (this.n() < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                        this.t = setTimeout(() => this.go((this.i + 1) % this.n()), 4500);
                    },
                    go(k) { this.i = k; this.restart(); },
                    st(k) {
                        const n = this.n();
                        if (k === this.i) return 'opacity-100 scale-100 rotate-0 translate-x-0';
                        if (k === (this.i + n - 1) % n) return 'opacity-0 scale-50 -rotate-[140deg] -translate-x-1/3';
                        return 'opacity-0 scale-50 rotate-[140deg] translate-x-1/3';
                    },
                    tilt(e) {
                        const r = this.$refs.stage.getBoundingClientRect();
                        this.mx = ((e.clientX - r.left) / r.width - .5) * 18;
                        this.my = ((e.clientY - r.top) / r.height - .5) * 18;
                    }
                 }"
                 @touchstart.passive="sx = $event.touches[0].clientX"
                 @touchend.passive="const d = $event.changedTouches[0].clientX - sx; if (Math.abs(d) > 40 && n() > 1) go((i + (d < 0 ? 1 : n() - 1)) % n())">

                <div x-ref="stage" class="relative aspect-square" @pointermove="tilt($event)" @pointerleave="mx = 0; my = 0">

                    {{-- ghost dish name behind the plate --}}
                    <template x-for="(item, k) in items" :key="'g' + item.id">
                        <div class="stroke-text absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[150%] text-center whitespace-nowrap font-extrabold uppercase text-[clamp(3.5rem,15vw,9rem)] leading-none transition-all duration-700 pointer-events-none"
                             :class="k === i ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" x-text="item.name"></div>
                    </template>

                    {{-- discs --}}
                    <div class="absolute inset-[9%] rounded-full bg-[#f5a524] translate-x-[3%] translate-y-[3%] transition-transform duration-300" :style="'transform: translate(' + (mx * -.6) + 'px,' + (my * -.6) + 'px)'"></div>
                    <div class="absolute inset-[4%] rounded-full border-2 border-dashed border-white/25"></div>

                    {{-- rotating text ring --}}
                    <svg class="absolute inset-0 w-full h-full animate-[spin-slow_26s_linear_infinite]" viewBox="0 0 200 200" aria-hidden="true">
                        <defs><path id="ovia-ring" d="M100,100 m-93,0 a93,93 0 1,1 186,0 a93,93 0 1,1 -186,0"/></defs>
                        <text fill="#fbf3e4" fill-opacity=".75" font-size="8.5" font-weight="700" letter-spacing="2"><textPath href="#ovia-ring" textLength="580" lengthAdjust="spacing">ORDER NOW ✦ FRESH &amp; HOT ✦ AT YOUR DOOR IN 30 MINS ✦ OVIA ✦</textPath></text>
                    </svg>

                    {{-- the plates --}}
                    <div class="absolute inset-[13%] transition-transform duration-300 ease-out" :style="'transform: translate(' + mx + 'px,' + my + 'px)'">
                        <template x-for="(item, k) in items" :key="item.id">
                            <img :src="item.image" :alt="item.name"
                                 class="absolute inset-0 h-full w-full rounded-full object-cover shadow-[0_30px_60px_rgba(0,0,0,.5)] ring-8 ring-white/10 transition-all duration-[900ms] ease-[cubic-bezier(.2,.8,.2,1)]"
                                 :class="st(k)">
                        </template>
                    </div>

                    {{-- price sticker --}}
                    <div class="absolute -top-1 right-0 sm:right-2 z-30 w-24 sm:w-32 text-[#0b3d1e] animate-[wobble_4s_ease-in-out_infinite]" x-show="n() > 0">
                        <svg viewBox="0 0 100 100" class="w-full drop-shadow-lg"><polygon points="100.0,50.0 92.2,58.4 96.2,69.1 85.8,73.9 85.4,85.4 73.9,85.8 69.1,96.2 58.4,92.2 50.0,100.0 41.6,92.2 30.9,96.2 26.1,85.8 14.6,85.4 14.2,73.9 3.8,69.1 7.8,58.4 0.0,50.0 7.8,41.6 3.8,30.9 14.2,26.1 14.6,14.6 26.1,14.2 30.9,3.8 41.6,7.8 50.0,0.0 58.4,7.8 69.1,3.8 73.9,14.2 85.4,14.6 85.8,26.1 96.2,30.9 92.2,41.6" fill="#fbf3e4"/></svg>
                        <div class="absolute inset-0 grid place-content-center text-center leading-none">
                            <span class="text-[9px] sm:text-[11px] font-bold tracking-widest" x-text="cur().old ? 'OFFER' : 'ONLY'"></span>
                            <span class="font-extrabold text-sm sm:text-xl mt-0.5">Ksh.<span x-text="cur().price"></span></span>
                            <span class="text-[9px] sm:text-xs line-through opacity-60" x-show="cur().old" x-text="cur().old ? 'Ksh.' + cur().old : ''"></span>
                        </div>
                    </div>

                    {{-- rating chip --}}
                    <div class="absolute left-0 bottom-[20%] z-30 rounded-full bg-white/15 backdrop-blur px-3 py-1.5 text-xs sm:text-sm font-bold" x-show="n() > 0">★ <span x-text="cur().rating"></span></div>
                </div>

                {{-- info bar --}}
                <div class="relative z-30 -mt-3 flex items-center justify-between gap-3 rounded-3xl bg-white/10 backdrop-blur-md border border-white/15 px-5 py-3" x-show="n() > 0">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-widest text-amber-300" x-text="cur().cat"></p>
                        <p class="truncate text-lg sm:text-xl font-bold" x-text="cur().name"></p>
                    </div>
                    <button @click="$wire.addToCart(cur().id)" class="shrink-0 rounded-full bg-[#f5a524] hover:bg-amber-300 text-[#0b3d1e] font-extrabold px-5 py-2.5 transition active:scale-95">Order now</button>
                </div>

                {{-- thumbnails with countdown ring --}}
                <div class="mt-4 flex justify-center gap-3" x-show="n() > 1">
                    <template x-for="(item, k) in items" :key="'t' + item.id">
                        <button @click="go(k)" class="relative h-14 w-14 rounded-full transition duration-500" :class="k === i ? 'scale-110' : 'opacity-60 hover:opacity-100 scale-90'" :aria-label="item.name">
                            <img :src="item.image" alt="" class="absolute inset-[5px] h-[calc(100%-10px)] w-[calc(100%-10px)] rounded-full object-cover">
                            <svg viewBox="0 0 44 44" class="absolute inset-0 -rotate-90">
                                <circle cx="22" cy="22" r="20" fill="none" stroke="rgba(255,255,255,.25)" stroke-width="2"/>
                                <template x-if="k === i"><circle cx="22" cy="22" r="20" fill="none" stroke="#f5a524" stroke-width="3" stroke-linecap="round" stroke-dasharray="126" style="animation: ring 4.5s linear forwards"/></template>
                            </svg>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== TICKER ===================== --}}
    @php
        $words = $categories->pluck('name')->filter()->values();
        if ($words->isEmpty()) { $words = collect(['Pizza', 'Burgers', 'Sea Food', 'Meat', 'Drinks']); }
        $loop4 = $words->concat($words)->concat($words)->concat($words);
    @endphp
    <div class="relative z-20 -mt-12 md:-mt-16 overflow-hidden py-8" aria-hidden="true">
        <div class="-rotate-[1.5deg] scale-105 bg-[#9a521c] text-[#fbf3e4] shadow-xl py-3 md:py-4">
            <div class="flex w-max animate-[marquee_32s_linear_infinite]">
                @for($r = 0; $r < 2; $r++)
                    <div class="flex shrink-0 items-center">
                        @foreach($loop4 as $w)
                            <span class="px-5 text-xl md:text-3xl font-extrabold uppercase tracking-wide whitespace-nowrap">{{ $w }}</span>
                            <span class="text-amber-300 text-xl md:text-2xl">✦</span>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>

    {{-- ===================== PROMOTIONS (media only) ===================== --}}
    @if(count($promotions))
    <section class="ovia-pattern relative border-y border-gray-100 py-6 md:py-10 rv" aria-label="Active offers"
        x-data="{
            t: null, idx: 0, total: {{ count($promotions) }},
            stepW() { const el = this.$refs.track; return el.firstElementChild.offsetWidth + 16; },
            go(dir) {
                const el = this.$refs.track;
                if (dir > 0 && el.scrollLeft + el.clientWidth >= el.scrollWidth - 4) el.scrollTo({ left: 0, behavior: 'smooth' });
                else el.scrollBy({ left: dir * this.stepW(), behavior: 'smooth' });
            },
            to(d) { this.$refs.track.scrollTo({ left: d * this.stepW(), behavior: 'smooth' }); },
            onScroll() { this.idx = Math.min(this.total - 1, Math.round(this.$refs.track.scrollLeft / this.stepW())); },
            start() { if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return; this.stop(); this.t = setInterval(() => this.go(1), 3500); },
            stop() { clearInterval(this.t); }
        }"
        x-init="start()" @mouseenter="stop()" @mouseleave="start()" @touchstart.passive="stop()" @touchend.passive="start()">

        <div x-ref="track" @scroll.passive="onScroll()" class="flex gap-4 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth px-4 md:px-10 py-4">
            @foreach($promotions as $promo)
                <a href="/promotions/{{ $promo['id'] }}" wire:navigate aria-label="{{ $promo['title'] }}"
                   class="group snap-start shrink-0 w-[85%] sm:w-[48%] lg:w-[32%] h-48 sm:h-56 lg:h-64 overflow-hidden rounded-[2rem] bg-[#9a521c] ring-4 ring-white shadow-xl transition duration-500 md:odd:rotate-1 md:even:-rotate-1 hover:!rotate-0 hover:-translate-y-1 hover:shadow-2xl">
                    @if($promo['url'] && $promo['video'])
                        <video src="{{ $promo['url'] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" autoplay muted loop playsinline preload="metadata"></video>
                    @elseif($promo['url'])
                        <img src="{{ $promo['url'] }}" alt="{{ $promo['title'] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                    @endif
                </a>
            @endforeach
        </div>

        {{-- arrows (desktop) --}}
        <button @click="go(-1)" class="hidden md:grid absolute left-3 top-1/2 -translate-y-1/2 z-10 h-11 w-11 place-items-center rounded-full bg-[#0b3d1e] text-white shadow-lg transition hover:bg-[#9a521c] active:scale-90" aria-label="Previous offer">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button @click="go(1)" class="hidden md:grid absolute right-3 top-1/2 -translate-y-1/2 z-10 h-11 w-11 place-items-center rounded-full bg-[#0b3d1e] text-white shadow-lg transition hover:bg-[#9a521c] active:scale-90" aria-label="Next offer">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>

        {{-- progress dots --}}
        <div class="mt-2 flex justify-center gap-2">
            <template x-for="d in total" :key="d">
                <button @click="to(d - 1)" class="h-2 rounded-full transition-all duration-500" :class="idx === d - 1 ? 'w-8 bg-[#9a521c]' : 'w-2 bg-[#0b3d1e]/25'" :aria-label="'Offer ' + d"></button>
            </template>
        </div>
    </section>
    @endif

    {{-- ===================== CATEGORIES ===================== --}}
    <section id="menu" class="relative mx-auto max-w-7xl scroll-mt-20 px-5 py-16 md:py-28">
        <div class="rv mb-12 flex items-end justify-between gap-6 md:mb-16">
            <div>
                <p class="text-sm font-extrabold uppercase tracking-[.3em] text-[#9a521c]">What are you craving?</p>
                <h2 class="mt-2 text-4xl font-extrabold leading-[.95] tracking-tight md:text-7xl">
                    Browse Menu <span class="relative inline-block text-[#9a521c]">Categories<svg class="absolute -bottom-2 left-0 h-3 w-full" viewBox="0 0 200 12" preserveAspectRatio="none" fill="none" stroke="#f5a524" stroke-width="5" stroke-linecap="round"><path d="M3 8 Q50 0 100 7 T197 6"/></svg></span>
                </h2>
            </div>
            {{-- spinning badge --}}
            <div class="relative hidden h-28 w-28 shrink-0 sm:block lg:h-36 lg:w-36">
                <svg class="absolute inset-0 h-full w-full animate-[spin-slow_22s_linear_infinite]" viewBox="0 0 200 200" aria-hidden="true">
                    <defs><path id="ovia-ring2" d="M100,100 m-88,0 a88,88 0 1,1 176,0 a88,88 0 1,1 -176,0"/></defs>
                    <text fill="#0b3d1e" font-size="15" font-weight="800" letter-spacing="3"><textPath href="#ovia-ring2" textLength="548" lengthAdjust="spacing">FRESH ✦ HOT ✦ FAST ✦ OVIA ✦ FRESH ✦ HOT ✦</textPath></text>
                </svg>
                <span class="absolute inset-[28%] grid place-items-center rounded-full bg-[#f5a524] text-2xl lg:text-3xl">🍴</span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-x-4 gap-y-8 md:gap-x-6 lg:grid-cols-4">
            @forelse($categories as $cat)
                <div class="rv lg:even:mt-12" style="transition-delay: {{ ($loop->index % 4) * 90 }}ms">
                    <a href="/#menu" class="group block">
                        <div class="relative aspect-[4/5] overflow-hidden rounded-t-full rounded-b-[2rem] border-2 border-[#e3cdb3] bg-[#f6ead8] transition duration-500 group-hover:-translate-y-2 group-hover:border-[#9a521c] group-hover:bg-[#9a521c] group-hover:shadow-2xl">
                            <span class="absolute inset-x-0 top-[24%] text-center text-7xl font-extrabold text-[#9a521c]/10 transition duration-500 group-hover:text-white/15 sm:text-8xl">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="absolute inset-x-[10%] bottom-[22%] top-[13%] grid place-items-center">
                                @if($cat->image)
                                    <img src="{{ asset('storage/'.$cat->image) }}" alt="{{ $cat->name }}" class="max-h-full object-contain drop-shadow-xl transition duration-500 group-hover:-translate-y-2 group-hover:scale-110 group-hover:-rotate-6">
                                @else
                                    <span class="grid h-20 w-20 place-items-center rounded-full bg-white text-3xl font-extrabold text-[#0b3d1e]">{{ substr($cat->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div class="absolute inset-x-3 bottom-3 flex items-center justify-between rounded-full bg-[#0b3d1e] py-2 pl-4 pr-2 text-white transition group-hover:bg-white group-hover:text-[#0b3d1e]">
                                <span class="truncate font-extrabold">{{ $cat->name }}</span>
                                <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#f5a524] text-[#0b3d1e] transition group-hover:rotate-45">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-500">No categories available yet.</p>
            @endforelse
        </div>

        <div class="rv mt-14 text-center">
            <a href="/#menu" class="inline-flex items-center gap-2 rounded-full bg-[#0b3d1e] px-9 py-4 text-lg font-bold text-white transition hover:bg-[#9a521c] active:scale-95">View Menu <span aria-hidden="true">&rarr;</span></a>
        </div>
    </section>

    {{-- ===================== DELIVERY ===================== --}}
    <section id="delivery" class="ovia-pattern relative scroll-mt-20 overflow-hidden">
        <div class="mx-auto grid max-w-7xl items-center gap-4 px-5 pt-12 md:grid-cols-[1fr_1.1fr] md:pt-0 lg:px-8">
            <div class="rv relative z-10 md:py-20">
                <img src="{{ asset('images/logo.png') }}" alt="Ovia" class="w-64 max-w-full sm:w-80 lg:w-[26rem]">
                <h2 class="mt-3 text-3xl font-extrabold sm:text-5xl">Straight to your Door..</h2>

                <ol class="mt-6 flex flex-wrap gap-2 text-sm font-bold">
                    @foreach(['Choose', 'Order', 'Enjoy'] as $n => $step)
                        <li class="flex items-center gap-2 rounded-full bg-white/90 py-1.5 pl-1.5 pr-4 shadow-sm ring-1 ring-[#e3cdb3]">
                            <span class="grid h-7 w-7 place-items-center rounded-full bg-[#0b3d1e] text-xs text-white">{{ $n + 1 }}</span>{{ $step }}
                        </li>
                    @endforeach
                </ol>

                <form action="/#menu" method="GET" class="relative mt-6 max-w-md">
                    <input type="text" name="location" placeholder="Search your location.."
                           class="h-14 w-full rounded-full border-2 border-[#0b3d1e] bg-white pl-6 pr-16 shadow-lg focus:outline-none focus:ring-2 focus:ring-[#9a521c]">
                    <button class="absolute right-2 top-2 grid h-10 w-10 place-items-center rounded-full bg-[#9a521c] text-white transition hover:bg-[#0b3d1e] active:scale-90" aria-label="Search">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>
            </div>

            <div class="rv rv-r relative flex items-end justify-center self-end md:justify-end">
                {{-- 30 mins sticker --}}
                <div class="absolute left-2 top-4 z-20 grid h-24 w-24 animate-[wobble_4s_ease-in-out_infinite] place-content-center rounded-full bg-[#0b3d1e] text-center text-[#fbf3e4] shadow-xl ring-4 ring-[#f5a524] sm:h-28 sm:w-28 md:left-6 md:top-14">
                    <span class="text-3xl font-extrabold leading-none text-[#f5a524] sm:text-4xl">30</span>
                    <span class="text-[10px] font-bold tracking-widest sm:text-xs">MINS OR LESS</span>
                </div>
                <img src="{{ asset('images/rider.png') }}" alt="Ovia delivery rider" class="relative z-10 w-full max-w-lg object-contain md:w-[112%] md:max-w-none" loading="lazy">
                {{-- moving road --}}
                <div class="road absolute inset-x-0 bottom-1 h-1.5"></div>
            </div>
        </div>
    </section>

    {{-- ===================== ROOFTOP POOL ===================== --}}
    <section class="rv relative overflow-hidden bg-white">
        <div class="relative h-80 overflow-hidden sm:h-96 md:ml-[28%] md:h-[28rem] md:rounded-l-[6rem]">
            <div class="absolute inset-0 scale-110 bg-cover bg-center transition-transform duration-[2500ms] ease-out [.in_&]:scale-100" style="background-image:url('{{ asset('images/rooftop.jpg') }}')"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>

            {{-- spinning badge --}}
            <div class="absolute bottom-4 right-4 h-24 w-24 md:bottom-8 md:right-10 md:h-32 md:w-32">
                <svg class="absolute inset-0 h-full w-full animate-[spin-slow_20s_linear_infinite]" viewBox="0 0 200 200" aria-hidden="true">
                    <defs><path id="ovia-ring3" d="M100,100 m-88,0 a88,88 0 1,1 176,0 a88,88 0 1,1 -176,0"/></defs>
                    <circle cx="100" cy="100" r="100" fill="#0b3d1e"/>
                    <text fill="#fbf3e4" font-size="16" font-weight="800" letter-spacing="3"><textPath href="#ovia-ring3" textLength="548" lengthAdjust="spacing">ROOFTOP ✦ POOL ✦ ROOFTOP ✦ POOL ✦</textPath></text>
                </svg>
                <span class="absolute inset-[26%] grid place-items-center rounded-full bg-[#f5a524] text-2xl md:text-3xl">🏊</span>
            </div>
        </div>

        <div class="absolute left-0 top-1/2 w-[74%] -translate-y-1/2 rounded-r-[2rem] bg-[#0b3d1e] px-6 py-8 text-white shadow-2xl sm:px-10 sm:py-12 md:left-[8%] md:w-[38%] md:rounded-[2rem]">
            <p class="text-xs font-extrabold uppercase tracking-[.3em] text-[#f5a524]">✦ Ovia rooftop</p>
            <h2 class="mt-3 text-2xl font-extrabold uppercase leading-tight sm:text-4xl">Roof top swimming pool Burch</h2>
            <span class="mt-5 block h-1.5 w-20 rounded bg-[#f5a524]"></span>
        </div>
    </section>
</div>
    </section>
</div>