<div class="pb-28">

    {{-- title band --}}
    <section class="relative isolate bg-[#0b3d1e] text-[#fbf3e4]">
        <div class="absolute inset-0 -z-10" style="background: linear-gradient(rgba(11,61,30,.9), rgba(11,61,30,.96)), url('{{ asset('images/restaurant.jpg') }}') center/cover no-repeat, #0b3d1e;"></div>
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-5 py-10 md:flex-row md:items-end md:justify-between md:py-14 lg:px-8">
            <div>
                <h1 class="text-6xl font-extrabold uppercase leading-none tracking-tight sm:text-8xl">Menu</h1>
                <span class="mt-4 block h-1.5 w-16 bg-[#f5a524]"></span>
            </div>

            <div class="relative w-full md:max-w-sm">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#9a521c]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search for a dish or drink" autocomplete="off"
                       class="w-full rounded-full bg-[#fbf3e4] py-3.5 pl-12 pr-5 text-[#0b3d1e] shadow-xl shadow-black/20 placeholder:text-[#0b3d1e]/50 focus:outline-none focus:ring-2 focus:ring-[#f5a524]">
            </div>
        </div>
    </section>

    @unless($store['open'])
        <div class="bg-[#f5a524] text-[#0b3d1e]">
            <p class="mx-auto max-w-7xl px-5 py-3 text-sm font-bold lg:px-8">{{ $store['message'] }} You can still browse and fill your cart.</p>
        </div>
    @endunless

    {{-- categories (stay under the header while scrolling) --}}
    <div class="sticky top-[4.3rem] z-30 border-b border-[#0b3d1e]/10 bg-white/95 backdrop-blur">
        <div class="mx-auto max-w-7xl overflow-x-auto px-5 py-3 lg:px-8" style="scrollbar-width:none">
            <div class="flex w-max gap-2">
                <button wire:click="setCategory(null)" wire:key="cat-all"
                        class="rounded-full border px-5 py-2 text-sm font-bold transition {{ $category === null ? 'border-[#0b3d1e] bg-[#0b3d1e] text-white' : 'border-[#0b3d1e]/20 text-[#0b3d1e] hover:border-[#0b3d1e]' }}">All</button>
                @foreach($categories as $cat)
                    <button wire:click="setCategory({{ $cat->id }})" wire:key="cat-{{ $cat->id }}"
                            class="flex items-center gap-2 rounded-full border py-1.5 pl-1.5 pr-4 text-sm font-bold transition {{ $category === $cat->id ? 'border-[#0b3d1e] bg-[#0b3d1e] text-white' : 'border-[#0b3d1e]/20 text-[#0b3d1e] hover:border-[#0b3d1e]' }}">
                        <span class="h-8 w-8 shrink-0 overflow-hidden rounded-full bg-[#f6ead8]">
                            @if($cat->image)<img src="{{ asset('storage/'.$cat->image) }}" alt="" class="h-full w-full object-cover" loading="lazy">@endif
                        </span>
                        {{ $cat->name }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- dishes --}}
    <div class="mx-auto max-w-7xl px-5 pt-8 lg:px-8" wire:loading.class="opacity-60" wire:target="setCategory, search, clearFilters">
        @if($items->isEmpty())
            <div class="border border-[#e3cdb3] bg-[#fbf3e4] px-6 py-16 text-center">
                <p class="text-2xl font-extrabold text-[#0b3d1e]">No dishes found</p>
                <button wire:click="clearFilters" class="mt-6 rounded-full bg-[#0b3d1e] px-8 py-3.5 font-bold text-white transition hover:bg-[#9a521c]">Show all</button>
            </div>
        @else
            <div class="grid grid-cols-2 gap-3 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
                @foreach($items as $item)
                    @php
                        $discounted = $item->active_price < $item->price;
                        $qty = $cart[$item->id]['quantity'] ?? 0;
                    @endphp
                    <article wire:key="item-{{ $item->id }}" class="group flex flex-col border border-[#e3cdb3] bg-white p-2 transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:p-3">
                        <div class="relative aspect-square overflow-hidden bg-[#f6ead8] sm:aspect-[4/3]">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-110" loading="lazy">
                            @endif
                            @if($discounted)
                                <span class="absolute left-0 top-3 bg-[#f5a524] px-3 py-1 text-xs font-extrabold uppercase text-[#0b3d1e]">Offer</span>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col px-1 pb-1 pt-3 sm:pt-4">
                            <p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#9a521c] sm:text-xs">{{ $item->category->name ?? 'Menu' }}</p>
                            <h3 class="mt-1 font-serif text-xl leading-tight text-[#0b3d1e] sm:text-2xl">{{ $item->name }}</h3>
                            @if($item->description)
                                <p class="mt-1 hidden line-clamp-2 text-sm text-[#0b3d1e]/60 sm:block">{{ $item->description }}</p>
                            @endif

                            <div class="mt-auto flex items-center justify-between gap-2 border-t border-dotted border-[#c9a27e] pt-3 sm:mt-4">
                                <div class="leading-tight">
                                    @if($discounted)<p class="text-xs text-[#0b3d1e]/50 line-through">Ksh. {{ number_format($item->price, 0) }}</p>@endif
                                    <p class="text-base font-extrabold text-[#0b3d1e] sm:text-lg">Ksh. {{ number_format($item->active_price, 0) }}</p>
                                </div>

                                @if($qty > 0)
                                    <div class="inline-flex items-center rounded-full bg-[#0b3d1e] text-white">
                                        <button wire:click="decrement({{ $item->id }})" class="grid h-9 w-9 place-items-center text-lg font-bold" aria-label="Less">&minus;</button>
                                        <span class="min-w-5 text-center text-sm font-bold">{{ $qty }}</span>
                                        <button wire:click="add({{ $item->id }})" class="grid h-9 w-9 place-items-center text-lg font-bold" aria-label="More">+</button>
                                    </div>
                                @else
                                    <button wire:click="add({{ $item->id }})" wire:loading.attr="disabled" wire:target="add({{ $item->id }})" aria-label="Add {{ $item->name }}"
                                            class="grid h-10 w-10 place-items-center rounded-full bg-[#f5a524] text-[#0b3d1e] transition hover:bg-[#0b3d1e] hover:text-white active:scale-90 disabled:opacity-60">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($total > $items->count())
                <div class="mt-12 text-center">
                    <button wire:click="loadMore" wire:loading.attr="disabled" wire:target="loadMore"
                            class="rounded-full border border-[#0b3d1e] px-10 py-3.5 font-bold text-[#0b3d1e] transition hover:bg-[#0b3d1e] hover:text-white disabled:opacity-60">
                        <span wire:loading.remove wire:target="loadMore">Show more</span>
                        <span wire:loading wire:target="loadMore">Loading...</span>
                    </button>
                </div>
            @endif
        @endif
    </div>

    {{-- cart bar --}}
    @if($cartCount > 0)
        <div x-data x-init="$nextTick(() => $el.classList.remove('translate-y-6', 'opacity-0'))"
             class="fixed bottom-4 left-1/2 z-40 w-[min(92vw,520px)] -translate-x-1/2 translate-y-6 opacity-0 transition duration-300">
            <a href="/checkout" class="flex items-center justify-between rounded-full bg-[#0b3d1e] py-2.5 pl-6 pr-2.5 text-white shadow-2xl shadow-black/30">
                <span class="font-bold">{{ $cartCount }} {{ \Illuminate\Support\Str::plural('item', $cartCount) }} &middot; Ksh. {{ number_format($cartTotal, 0) }}</span>
                <span class="rounded-full bg-[#f5a524] px-6 py-2.5 font-extrabold text-[#0b3d1e]">Checkout</span>
            </a>
        </div>
    @endif
</div>