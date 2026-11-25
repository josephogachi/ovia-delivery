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
    <section class="relative isolate overflow-hidden bg-[#0b3d1e] text-[#fbf3e4] rounded-b-[2.5rem] md:rounded-b-[5rem] pb-14 md:pb-20">
        {{-- restaurant photo + warm glow --}}
        <div class="absolute inset-0 -z-10" style="background: linear-gradient(rgba(11,61,30,.9), rgba(11,61,30,.96)), url('{{ asset('images/restaurant.jpg') }}') center/cover no-repeat, #0b3d1e;"></div>
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_78%_38%,rgba(245,165,36,.30),transparent_55%)]"></div>

        <div class="max-w-7xl mx-auto px-5 lg:px-8 pt-10 lg:pt-14 grid lg:grid-cols-[1.05fr_.95fr] gap-14 lg:gap-6 items-center">

            {{-- ---------- copy ---------- --}}
            <div class="relative z-10">
                <h1 class="font-extrabold leading-[.88] tracking-tight">
                    <span class="rise block text-2xl sm:text-3xl font-medium text-[#f1d9b5]" style="animation-delay:.15s">Order your</span>
                    <span class="rise block text-[clamp(3.6rem,11vw,8.5rem)] uppercase" style="animation-delay:.25s">Favorite</span>
                    <span class="rise block text-[clamp(3.6rem,11vw,8.5rem)] uppercase text-[#f5a524]" style="animation-delay:.35s">
                        Foods<svg class="inline-block w-[.9em] h-[.5em] ml-2 -mb-1" viewBox="0 0 60 30" fill="none" stroke="#f5a524" stroke-width="5" stroke-linecap="round"><path d="M3 20 Q15 2 30 16 T57 10"/></svg>
                    </span>
                </h1>

                <p class="rise mt-6 max-w-md text-base sm:text-lg text-[#f1d9b5]" style="animation-delay:.45s">Place your food order from your home and get it at your door in less than 30 mins.</p>

                <div class="rise relative mt-8 max-w-lg" style="animation-delay:.45s" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                    <div class="flex items-center bg-[#fbf3e4] rounded-full p-1.5 shadow-2xl shadow-black/30">
                        <svg class="w-5 h-5 ml-4 shrink-0 text-[#9a521c]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="search" wire:model.live.debounce.300ms="search" @focus="open = true" @input="open = true"
                               placeholder="Search for a dish or drink" autocomplete="off"
                               class="min-w-0 flex-1 bg-transparent px-3 py-3 text-[#0b3d1e] placeholder:text-[#0b3d1e]/50 focus:outline-none">
                        @if($search !== '')
                            <button type="button" wire:click="$set('search', '')" class="mr-1 grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#9a521c] text-white transition hover:bg-[#b4612a]" aria-label="Clear search">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                            </button>
                        @endif
                    </div>

                    @if(strlen(trim($search)) >= 2)
                        <div x-show="open" x-cloak class="absolute inset-x-0 top-full z-40 mt-2 max-h-80 overflow-y-auto bg-white text-[#0b3d1e] shadow-2xl rounded-2xl">
                            @forelse($results as $item)
                                <div wire:key="result-{{ $item->id }}" class="flex items-center gap-3 border-b border-gray-100 p-3 last:border-0">
                                    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-full bg-[#f6ead8]">
                                        @if($item->image)<img src="{{ asset('storage/'.$item->image) }}" alt="" class="h-full w-full object-cover">@endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-bold">{{ $item->name }}</p>
                                        <p class="text-xs text-[#9a521c]">{{ $item->category->name ?? 'Menu' }} &middot; Ksh.{{ number_format($item->active_price ?? $item->price, 0) }}</p>
                                    </div>
                                    <button type="button" wire:click="addToCart({{ $item->id }})" class="shrink-0 rounded-full bg-[#0b3d1e] px-4 py-2 text-sm font-bold text-white transition hover:bg-[#9a521c]">Add</button>
                                </div>
                            @empty
                                <p class="p-4 text-sm text-gray-500">No dishes found.</p>
                            @endforelse
                        </div>
                    @endif
                </div>

                <a href="/promotions" class="rise mt-6 inline-block text-sm font-semibold text-[#f1d9b5] underline underline-offset-4 decoration-amber-400 hover:text-white" style="animation-delay:.55s">See today's offers &rarr;</a>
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
                        <text fill="#fbf3e4" fill-opacity=".75" font-size="8.5" font-weight="700" letter-spacing="2"><textPath href="#ovia-ring" textLength="580" lengthAdjust="spacing">ORDER NOW • FRESH &amp; HOT • AT YOUR DOOR IN 30 MINS • OVIA •</textPath></text>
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

    {{-- ===================== PROMOTIONS (media only) ===================== --}}
    @if(count($promotions))
    <section class="ovia-pattern relative border-b border-gray-100 py-8 md:py-12 rv" aria-label="Active offers"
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

        <div x-ref="track" @scroll.passive="onScroll()" class="flex gap-4 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth px-4 md:px-10 py-2">
            @foreach($promotions as $promo)
                <a href="/promotions/{{ $promo['id'] }}" wire:navigate aria-label="{{ $promo['title'] }}"
                   class="group snap-start shrink-0 w-[85%] sm:w-[48%] lg:w-[32%] h-48 sm:h-56 lg:h-64 overflow-hidden rounded-2xl bg-[#9a521c] shadow-md transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    @if($promo['url'] && $promo['video'])
                        <video src="{{ $promo['url'] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" autoplay muted loop playsinline preload="metadata"></video>
                    @elseif($promo['url'])
                        <img src="{{ $promo['url'] }}" alt="{{ $promo['title'] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                    @endif
                </a>
            @endforeach
        </div>

        <button @click="go(-1)" class="hidden md:grid absolute left-3 top-1/2 -translate-y-1/2 z-10 h-11 w-11 place-items-center rounded-full bg-[#0b3d1e] text-white shadow-lg transition hover:bg-[#9a521c] active:scale-90" aria-label="Previous offer">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button @click="go(1)" class="hidden md:grid absolute right-3 top-1/2 -translate-y-1/2 z-10 h-11 w-11 place-items-center rounded-full bg-[#0b3d1e] text-white shadow-lg transition hover:bg-[#9a521c] active:scale-90" aria-label="Next offer">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>

        <div class="mt-4 flex justify-center gap-2">
            <template x-for="d in total" :key="d">
                <button @click="to(d - 1)" class="h-2 rounded-full transition-all duration-500" :class="idx === d - 1 ? 'w-8 bg-[#9a521c]' : 'w-2 bg-[#0b3d1e]/25'" :aria-label="'Offer ' + d"></button>
            </template>
        </div>
    </section>
    @endif

    {{-- ===================== CATEGORIES ===================== --}}
    <section id="menu" class="relative isolate scroll-mt-24 overflow-hidden bg-white py-16 md:py-24">
        {{-- faint outlined word behind the section --}}
        <span class="pointer-events-none absolute -right-6 top-6 -z-10 hidden select-none whitespace-nowrap text-[11rem] font-extrabold uppercase leading-none text-transparent [-webkit-text-stroke:2px_rgba(11,61,30,0.06)] lg:block" aria-hidden="true">Menu</span>
        {{-- soft amber glow --}}
        <span class="pointer-events-none absolute -left-40 top-1/3 -z-10 h-96 w-96 rounded-full bg-[#f5a524]/10 blur-3xl" aria-hidden="true"></span>

        <div class="mx-auto max-w-7xl px-5 lg:px-8">

            {{-- heading --}}
            <div class="rv mb-12 flex flex-col gap-6 md:mb-16 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="flex items-center gap-3 text-xs font-extrabold uppercase tracking-[.3em] text-[#9a521c]">
                        <span class="h-0.5 w-8 rounded-full bg-[#f5a524]" aria-hidden="true"></span>
                        From our kitchen
                    </p>
                    <h2 class="mt-4 text-3xl font-extrabold leading-[1.05] tracking-tight text-[#0b3d1e] sm:text-4xl md:text-5xl">
                        Browse <span class="text-[#9a521c]">Menu</span><br class="hidden sm:block"> Categories
                    </h2>
                </div>
                <div class="max-w-sm md:text-right">
                    <p class="text-[#0b3d1e]/70">Pick a category and get your favourites at your door in less than 30 mins.</p>
                    <a href="/menu" class="group mt-4 inline-flex items-center gap-2 rounded-full bg-[#0b3d1e] px-6 py-3 text-sm font-extrabold text-white transition hover:bg-[#9a521c] active:scale-95">
                        View full menu
                        <span class="transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            {{-- category plates --}}
            <div class="grid grid-cols-2 gap-x-4 gap-y-6 sm:grid-cols-3 sm:gap-6 lg:grid-cols-4 lg:gap-8">
                @forelse($categories as $cat)
                    <div class="rv" style="transition-delay: {{ ($loop->index % 4) * 80 }}ms">
                        <a href="/menu?category={{ $cat->id }}"
                           class="group relative flex h-full flex-col items-center rounded-[1.75rem] bg-[#fbf3e4] px-3 pb-5 pt-9 text-center ring-1 ring-[#e3cdb3] transition duration-500 hover:-translate-y-1.5 hover:bg-[#0b3d1e] hover:shadow-[0_24px_50px_-20px_rgba(11,61,30,0.6)] hover:ring-[#0b3d1e] focus-visible:-translate-y-1.5 focus-visible:bg-[#0b3d1e] sm:rounded-[2rem] sm:px-5 sm:pb-6">

                            {{-- index number --}}
                            <span class="absolute left-4 top-3.5 text-[11px] font-extrabold tracking-widest text-[#9a521c] transition-colors group-hover:text-[#f5a524] sm:left-5 sm:top-4 sm:text-xs" aria-hidden="true">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            {{-- plate: amber disc + dashed ring + photo (echoes the hero) --}}
                            <div class="relative aspect-square w-[78%]">
                                <span class="absolute inset-0 translate-x-[7%] translate-y-[7%] rounded-full bg-[#f5a524] transition-transform duration-500 group-hover:translate-x-0 group-hover:translate-y-0" aria-hidden="true"></span>
                                <span class="absolute -inset-[7%] rounded-full border-2 border-dashed border-[#0b3d1e]/15 transition duration-700 group-hover:rotate-90 group-hover:border-white/25" aria-hidden="true"></span>
                                <div class="relative h-full w-full overflow-hidden rounded-full bg-white shadow-[0_18px_30px_-12px_rgba(0,0,0,0.35)] ring-4 ring-white">
                                    @if($cat->image)
                                        <img src="{{ asset('storage/'.$cat->image) }}" alt="{{ $cat->name }}" loading="lazy"
                                             class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:rotate-6 group-hover:scale-110">
                                    @else
                                        <span class="absolute inset-0 grid place-items-center bg-[#f6ead8] text-5xl font-extrabold text-[#0b3d1e]/50 sm:text-6xl">{{ substr($cat->name, 0, 1) }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- name + action --}}
                            <h3 class="mt-6 w-full truncate text-base font-extrabold text-[#0b3d1e] transition-colors group-hover:text-white sm:text-lg md:text-xl">{{ $cat->name }}</h3>
                            <span class="mt-3 inline-flex items-center gap-1.5 rounded-full border border-[#0b3d1e]/20 px-3.5 py-1.5 text-xs font-bold text-[#0b3d1e] transition duration-300 group-hover:border-[#f5a524] group-hover:bg-[#f5a524] group-hover:text-[#0b3d1e]">
                                Explore
                                <span class="transition-transform duration-300 group-hover:translate-x-0.5" aria-hidden="true">&rarr;</span>
                            </span>
                        </a>
                    </div>
                @empty
                    <div class="col-span-full rounded-[2rem] border-2 border-dashed border-[#e3cdb3] bg-[#fbf3e4] px-6 py-14 text-center">
                        <p class="font-bold text-[#0b3d1e]">No categories available yet.</p>
                        <p class="mt-1 text-sm text-[#0b3d1e]/60">Our menu is being prepared — check back soon.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===================== DELIVERY + APP ===================== --}}
    <section id="delivery" class="ovia-pattern scroll-mt-24 overflow-hidden">
        <div class="mx-auto grid max-w-7xl items-end gap-4 px-5 lg:grid-cols-[1.05fr_.95fr] lg:gap-10 lg:px-8">

            <div class="rv self-center py-14 md:py-24">
                <h2 class="text-4xl font-extrabold leading-[.95] tracking-tight text-[#0b3d1e] sm:text-6xl">Straight to <span class="text-[#9a521c]">your door..</span></h2>

                <ol class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-[#0b3d1e]">
                    @foreach(['Choose', 'Order', 'Enjoy'] as $n => $step)
                        <li class="flex items-center gap-3">
                            <span class="grid h-8 w-8 place-items-center bg-[#0b3d1e] text-sm font-extrabold text-white">{{ $n + 1 }}</span>
                            <span class="text-lg font-bold">{{ $step }}</span>
                        </li>
                        @if(! $loop->last)<li class="hidden h-px w-8 bg-[#0b3d1e]/30 sm:block" aria-hidden="true"></li>@endif
                    @endforeach
                </ol>

                <div class="mt-10 border-t border-[#0b3d1e]/15 pt-8">
                    <p class="text-sm font-bold uppercase tracking-[.25em] text-[#9a521c]">Get the Ovia app</p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        {{-- point these to the PWA install flow later --}}
                        <a href="#" data-pwa-install="ios" class="inline-flex items-center gap-3 rounded-xl bg-black px-5 py-2.5 text-white transition hover:bg-[#0b3d1e]">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.152 6.896c-.948 0-2.415-1.078-3.96-1.04-2.04.027-3.91 1.183-4.961 3.014-2.117 3.675-.546 9.103 1.519 12.09 1.013 1.454 2.208 3.09 3.792 3.039 1.52-.065 2.09-.987 3.935-.987 1.831 0 2.35.987 3.96.948 1.637-.026 2.676-1.48 3.676-2.948 1.156-1.688 1.636-3.325 1.662-3.415-.039-.013-3.182-1.221-3.22-4.857-.026-3.04 2.48-4.494 2.597-4.559-1.429-2.09-3.623-2.324-4.39-2.376-2-.156-3.675 1.09-4.61 1.09zM15.53 3.83c.843-1.012 1.4-2.427 1.245-3.83-1.207.052-2.662.805-3.532 1.818-.78.896-1.454 2.338-1.273 3.714 1.338.104 2.715-.688 3.559-1.701"/></svg>
                            <span class="leading-tight"><span class="block text-[10px] uppercase tracking-wide">Download on the</span><span class="block text-xl font-bold">App Store</span></span>
                        </a>
                        <a href="#" data-pwa-install="android" class="inline-flex items-center gap-3 rounded-xl bg-black px-5 py-2.5 text-white transition hover:bg-[#0b3d1e]">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22.018 13.298l-3.919 2.218-3.515-3.493 3.543-3.521 3.891 2.202a1.49 1.49 0 0 1 0 2.594zM1.337.924a1.486 1.486 0 0 0-.112.568v21.017c0 .217.045.419.124.6l11.155-11.087L1.337.924zm12.207 10.065l3.258-3.238L3.45.195a1.466 1.466 0 0 0-.946-.179l11.04 10.973zm0 2.067l-11 10.933c.298.036.612-.016.906-.183l13.324-7.54-3.23-3.21z"/></svg>
                            <span class="leading-tight"><span class="block text-[10px] uppercase tracking-wide">Get it on</span><span class="block text-xl font-bold">Google Play</span></span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- rider on the road, with a flat amber square behind --}}
            <div class="rv rv-r relative flex min-h-[300px] items-end justify-center sm:min-h-[420px]">
                <span class="absolute bottom-0 right-2 aspect-square w-[78%] bg-[#f5a524]" aria-hidden="true"></span>
                <img src="{{ asset('images/rider.png') }}" alt="Ovia delivery rider" class="relative z-10 w-[92%] object-contain object-bottom" loading="lazy">
            </div>
        </div>

        {{-- the road --}}
        <div class="relative h-5 bg-[#0b3d1e]" aria-hidden="true">
            <span class="absolute inset-x-0 top-1/2 h-0.5 -translate-y-1/2" style="background: repeating-linear-gradient(90deg, #f5a524 0 28px, transparent 28px 52px)"></span>
        </div>
    </section>

    {{-- ===================== ROOFTOP : collage ===================== --}}
    <section class="relative isolate bg-[#0b3d1e] text-[#fbf3e4]">
        <div class="absolute inset-0 -z-10" style="background: linear-gradient(rgba(11,61,30,.9), rgba(11,61,30,.96)), url('{{ asset('images/restaurant.jpg') }}') center/cover no-repeat, #0b3d1e;"></div>

        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 md:py-24 lg:grid-cols-[.8fr_1.2fr] lg:gap-20 lg:px-8">
            <div class="rv">
                <p class="text-sm font-bold uppercase tracking-[.3em] text-[#f5a524]">Ovia rooftop</p>
                <h2 class="mt-4 text-4xl font-extrabold uppercase leading-[.95] sm:text-6xl">Roof top<br>swimming pool<br><span class="text-[#f5a524]">Burch</span></h2>
                <a href="/promotions" class="mt-8 inline-block rounded-full bg-[#f5a524] px-8 py-3.5 font-extrabold text-[#0b3d1e] transition hover:bg-amber-300 active:scale-95">See today's offers</a>
            </div>

            {{-- one tall rectangle + two squares (public/images/rooftop-1.jpg, -2.jpg, -3.jpg) --}}
            <div class="rv relative">
                <span class="absolute -left-3 -top-3 h-24 w-24 bg-[#f5a524] sm:h-32 sm:w-32" aria-hidden="true"></span>
                <div class="relative z-10 grid grid-cols-2 grid-rows-2 gap-3 md:gap-4">
                    <div class="row-span-2 bg-[#9a521c]/40 bg-cover bg-center" style="background-image:url('{{ asset('images/rooftop-1.jpg') }}')"></div>
                    <div class="aspect-square bg-[#9a521c]/40 bg-cover bg-center" style="background-image:url('{{ asset('images/rooftop-2.jpg') }}')"></div>
                    <div class="aspect-square bg-[#9a521c]/40 bg-cover bg-center" style="background-image:url('{{ asset('images/rooftop-3.jpg') }}')"></div>
                </div>
            </div>
        </div>
    </section>
</div>