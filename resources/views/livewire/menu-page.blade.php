<div class="mx-auto max-w-7xl px-5 pb-16 pt-10 sm:pt-14 lg:px-8">

    {{-- title + search --}}
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight text-[#0b3d1e] sm:text-6xl">Menu</h1>
            <span class="mt-4 block h-1 w-14 bg-[#f5a524]"></span>
        </div>

        <div class="relative w-full md:max-w-sm">
            <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#9a521c]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search for a dish or drink" autocomplete="off"
                   class="w-full rounded-full border border-[#0b3d1e]/25 bg-white py-3.5 pl-12 pr-5 text-[#0b3d1e] placeholder:text-[#0b3d1e]/50 focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
        </div>
    </div>

    {{-- categories --}}
    <div class="sticky top-[4.3rem] z-30 -mx-5 mt-8 border-b border-[#0b3d1e]/10 bg-white/95 px-5 py-3 backdrop-blur lg:-mx-8 lg:px-8">
        <div class="flex gap-2 overflow-x-auto pb-1" style="scrollbar-width:none">
            <button wire:click="setCategory(null)" wire:key="cat-all"
                    class="shrink-0 rounded-full border px-5 py-2.5 text-sm font-bold transition {{ $category === null ? 'border-[#0b3d1e] bg-[#0b3d1e] text-white' : 'border-[#0b3d1e]/25 text-[#0b3d1e] hover:border-[#0b3d1e]' }}">All</button>
            @foreach($categories as $cat)
                <button wire:click="setCategory({{ $cat->id }})" wire:key="cat-{{ $cat->id }}"
                        class="shrink-0 rounded-full border px-5 py-2.5 text-sm font-bold transition {{ $category === $cat->id ? 'border-[#0b3d1e] bg-[#0b3d1e] text-white' : 'border-[#0b3d1e]/25 text-[#0b3d1e] hover:border-[#0b3d1e]' }}">{{ $cat->name }}</button>
            @endforeach
        </div>
    </div>

    {{-- dishes --}}
    <div wire:loading.class="opacity-60" wire:target="setCategory, search, clearFilters" class="mt-8 transition-opacity">
        @if($items->isEmpty())
            <div class="border border-[#e3cdb3] bg-[#fbf3e4] px-6 py-16 text-center">
                <p class="text-2xl font-extrabold text-[#0b3d1e]">No dishes found</p>
                <button wire:click="clearFilters" class="mt-6 rounded-full bg-[#0b3d1e] px-8 py-3.5 font-bold text-white transition hover:bg-[#9a521c]">Show all dishes</button>
            </div>
        @else
            <p class="mb-5 text-sm font-semibold text-[#0b3d1e]/60">{{ $total }} {{ \Illuminate\Support\Str::plural('dish', $total) }}</p>

            <div class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
                @foreach($items as $item)
                    @php $discounted = $item->active_price < $item->price; @endphp
                    <div wire:key="item-{{ $item->id }}" class="group flex flex-col border border-[#e3cdb3] bg-white">
                        <div class="relative aspect-square overflow-hidden bg-[#f6ead8]">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-110" loading="lazy">
                            @endif
                            @if($discounted)
                                <span class="absolute left-0 top-3 bg-[#f5a524] px-3 py-1 text-xs font-extrabold uppercase text-[#0b3d1e]">Offer</span>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#9a521c]">{{ $item->category->name ?? 'Menu' }}</p>
                            <h3 class="mt-1 text-lg font-extrabold leading-tight text-[#0b3d1e]">{{ $item->name }}</h3>
                            @if($item->description)
                                <p class="mt-1 line-clamp-2 text-sm text-[#0b3d1e]/60">{{ $item->description }}</p>
                            @endif

                            <div class="mt-auto flex items-end justify-between gap-2 pt-4">
                                <div>
                                    @if($discounted)<p class="text-xs text-[#0b3d1e]/50 line-through">Ksh. {{ number_format($item->price, 0) }}</p>@endif
                                    <p class="text-lg font-extrabold text-[#0b3d1e]">Ksh. {{ number_format($item->active_price, 0) }}</p>
                                </div>
                                <button wire:click="addToCart({{ $item->id }})" wire:loading.attr="disabled" wire:target="addToCart({{ $item->id }})"
                                        class="rounded-full bg-[#0b3d1e] px-5 py-2 text-sm font-bold text-white transition hover:bg-[#9a521c] active:scale-95 disabled:opacity-60">Add</button>
                            </div>
                        </div>
                    </div>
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
</div>