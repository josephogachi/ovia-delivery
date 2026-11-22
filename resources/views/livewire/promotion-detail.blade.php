<div class="mx-auto max-w-7xl px-5 py-10 sm:py-14 lg:px-8">
    <a href="/promotions" wire:navigate class="text-sm font-bold text-[#9a521c] hover:underline">&larr; All offers</a>

    {{-- offer --}}
    <div class="mt-6 grid items-center gap-8 lg:grid-cols-[1.2fr_.8fr] lg:gap-14">
        <div class="aspect-video overflow-hidden rounded-2xl bg-[#9a521c]">
            <x-promo-media :promo="$promotion" class="h-full w-full object-cover" />
        </div>

        <div>
            @if($promotion->discount_percentage)
                <span class="inline-block bg-[#f5a524] px-4 py-2 text-sm font-extrabold uppercase tracking-wide text-[#0b3d1e]">{{ number_format($promotion->discount_percentage, 0) }}% off</span>
            @endif
            <h1 class="mt-4 text-4xl font-extrabold leading-[1.02] tracking-tight text-[#0b3d1e] sm:text-5xl">{{ $promotion->title }}</h1>

            @if($promotion->getAttribute('description'))
                <p class="mt-4 text-lg text-[#0b3d1e]/75">{{ $promotion->getAttribute('description') }}</p>
            @endif

            @if($promotion->start_date || $promotion->end_date)
                <p class="mt-5 text-sm font-bold uppercase tracking-[.2em] text-[#9a521c]">
                    @if($promotion->start_date && $promotion->end_date)
                        {{ $promotion->start_date->format('d M') }} &ndash; {{ $promotion->end_date->format('d M Y') }}
                    @elseif($promotion->end_date)
                        Until {{ $promotion->end_date->format('d M Y') }}
                    @else
                        From {{ $promotion->start_date->format('d M Y') }}
                    @endif
                </p>
            @endif
        </div>
    </div>

    {{-- dishes in the offer --}}
    <h2 class="mt-16 text-3xl font-extrabold tracking-tight text-[#0b3d1e]">Included in this offer</h2>
    <span class="mt-3 block h-1 w-14 bg-[#f5a524]"></span>

    <div class="mt-10 grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
        @forelse($promotion->menuItems as $item)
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

                    <div class="mt-auto flex items-end justify-between gap-2 pt-4">
                        <div>
                            @if($discounted)<p class="text-xs text-[#0b3d1e]/50 line-through">Ksh. {{ number_format($item->price, 0) }}</p>@endif
                            <p class="text-lg font-extrabold text-[#0b3d1e]">Ksh. {{ number_format($item->active_price, 0) }}</p>
                        </div>
                        <button wire:click="addToCart({{ $item->id }})" wire:loading.attr="disabled"
                                class="rounded-full bg-[#0b3d1e] px-5 py-2 text-sm font-bold text-white transition hover:bg-[#9a521c] active:scale-95 disabled:opacity-60">Add</button>
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-full text-[#0b3d1e]/60">No dishes have been linked to this offer yet.</p>
        @endforelse
    </div>
</div>