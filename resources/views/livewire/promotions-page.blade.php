<div class="mx-auto max-w-7xl px-5 py-12 sm:py-16 lg:px-8">
    <h1 class="text-4xl font-extrabold tracking-tight text-[#0b3d1e] sm:text-6xl">Offers</h1>
    <span class="mt-4 block h-1 w-14 bg-[#f5a524]"></span>

    @if($promotions->isEmpty())
        <div class="mt-12 border border-[#e3cdb3] bg-[#fbf3e4] px-6 py-16 text-center">
            <p class="text-2xl font-extrabold text-[#0b3d1e]">No offers right now</p>
            <a href="/#menu" class="mt-6 inline-block rounded-full bg-[#0b3d1e] px-8 py-3.5 font-bold text-white transition hover:bg-[#9a521c]">Browse the menu</a>
        </div>
    @else
        <div class="mt-12 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($promotions as $promo)
                <a wire:key="promo-{{ $promo->id }}" href="/promotions/{{ $promo->id }}" wire:navigate class="group block">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-[#9a521c]">
                        <x-promo-media :promo="$promo" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" />

                        @if($promo->discount_percentage)
                            <span class="absolute left-0 top-5 bg-[#f5a524] px-4 py-2 text-sm font-extrabold uppercase tracking-wide text-[#0b3d1e]">{{ number_format($promo->discount_percentage, 0) }}% off</span>
                        @endif
                        @if($promo->endingSoon())
                            <span class="absolute right-4 top-4 bg-[#0b3d1e] px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-white">Ending soon</span>
                        @endif
                    </div>

                    <div class="mt-4 flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <h2 class="truncate text-xl font-extrabold text-[#0b3d1e] sm:text-2xl">{{ $promo->title }}</h2>
                            @if($promo->end_date)
                                <p class="mt-1 text-sm text-[#0b3d1e]/60">Until {{ $promo->end_date->format('d M Y') }}</p>
                            @endif
                        </div>
                        <span class="mt-1 shrink-0 font-bold text-[#9a521c] transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>