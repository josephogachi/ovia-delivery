<div x-data="{ open: false }" @keydown.escape.window="open = false" @open-cart.window="open = true"
     x-effect="document.documentElement.classList.toggle('overflow-hidden', open)">

    {{-- header button --}}
    <button type="button" @click="open = true" class="relative grid h-11 w-11 place-items-center rounded-full border border-[#0b3d1e]/20 text-[#0b3d1e] transition hover:bg-[#0b3d1e] hover:text-white" aria-label="Open cart">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        @if($count > 0)
            <span class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-[#f5a524] px-1 text-[11px] font-extrabold text-[#0b3d1e]">{{ $count }}</span>
        @endif
    </button>

    {{-- drawer --}}
    <div x-show="open" x-cloak class="fixed inset-0 z-[70]" role="dialog" aria-modal="true" aria-label="Your order">
        <div x-show="open" x-transition.opacity class="absolute inset-0 bg-black/50" @click="open = false"></div>

        <aside x-show="open"
               x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
               x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
               class="absolute right-0 top-0 flex h-full w-full max-w-md flex-col bg-white shadow-2xl">

            <div class="flex items-center justify-between border-b border-[#e3cdb3] px-6 py-5">
                <h2 class="text-2xl font-extrabold text-[#0b3d1e]">Your order</h2>
                <button type="button" @click="open = false" class="grid h-10 w-10 place-items-center rounded-full border border-[#0b3d1e]/20 text-[#0b3d1e] hover:bg-[#0b3d1e] hover:text-white" aria-label="Close">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-6">
                @forelse($cart as $id => $item)
                    <div wire:key="drawer-line-{{ $id }}" class="flex items-center gap-4 border-b border-[#e3cdb3]/60 py-4">
                        <div class="h-16 w-16 shrink-0 overflow-hidden bg-[#f6ead8]">
                            @if(!empty($item['image']))<img src="{{ asset('storage/'.$item['image']) }}" alt="" class="h-full w-full object-cover">@endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-bold text-[#0b3d1e]">{{ $item['name'] }}</p>
                            <p class="text-sm text-[#0b3d1e]/60">Ksh. {{ number_format($item['price'], 0) }}</p>
                            <div class="mt-2 inline-flex items-center border border-[#0b3d1e]/25">
                                <button type="button" wire:click="decrement({{ $id }})" class="grid h-8 w-8 place-items-center text-lg font-bold text-[#0b3d1e] hover:bg-[#0b3d1e] hover:text-white" aria-label="Less">&minus;</button>
                                <span class="w-8 text-center text-sm font-bold text-[#0b3d1e]">{{ $item['quantity'] }}</span>
                                <button type="button" wire:click="increment({{ $id }})" class="grid h-8 w-8 place-items-center text-lg font-bold text-[#0b3d1e] hover:bg-[#0b3d1e] hover:text-white" aria-label="More">+</button>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-extrabold text-[#0b3d1e]">Ksh. {{ number_format($item['price'] * $item['quantity'], 0) }}</p>
                            <button type="button" wire:click="remove({{ $id }})" class="mt-2 text-xs font-bold text-[#9a521c] hover:underline">Remove</button>
                        </div>
                    </div>
                @empty
                    <div class="py-20 text-center">
                        <p class="text-xl font-extrabold text-[#0b3d1e]">Your cart is empty</p>
                        <a href="/menu" @click="open = false" class="mt-6 inline-block rounded-full bg-[#0b3d1e] px-8 py-3.5 font-bold text-white transition hover:bg-[#9a521c]">Browse the menu</a>
                    </div>
                @endforelse
            </div>

            @if($count > 0)
                <div class="border-t border-[#e3cdb3] px-6 py-5">
                    <div class="space-y-1 text-[#0b3d1e]">
                        <div class="flex items-center justify-between text-sm"><span>Subtotal</span><span class="font-bold">Ksh. {{ number_format($subtotal, 0) }}</span></div>
                        <div class="flex items-center justify-between text-sm"><span>Delivery</span><span class="font-bold">{{ $fee > 0 ? 'Ksh. ' . number_format($fee, 0) : 'Free' }}</span></div>
                        <div class="flex items-center justify-between pt-1">
                            <span class="text-lg font-extrabold">Total</span>
                            <span class="text-2xl font-extrabold">Ksh. {{ number_format($total, 0) }}</span>
                        </div>
                    </div>
                    @unless($store['open'])
                        <p class="mt-3 bg-[#fbf3e4] px-3 py-2 text-sm font-bold text-[#0b3d1e]">{{ $store['message'] }}</p>
                    @endunless
                    <a href="/checkout" class="mt-4 block rounded-full bg-[#0b3d1e] py-4 text-center font-extrabold text-white transition hover:bg-[#9a521c]">Checkout</a>
                    <button type="button" @click="open = false" class="mt-3 w-full text-center text-sm font-bold text-[#9a521c] hover:underline">Continue browsing</button>
                </div>
            @endif
        </aside>
    </div>
</div>