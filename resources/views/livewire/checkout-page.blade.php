<div class="mx-auto max-w-6xl px-5 py-12 sm:py-16 lg:px-8">
    <h1 class="text-4xl font-extrabold tracking-tight text-[#0b3d1e] sm:text-5xl">Checkout</h1>
    <span class="mt-4 block h-1 w-14 bg-[#f5a524]"></span>

    @unless($store['open'])
        <p class="mt-8 border-l-4 border-[#f5a524] bg-[#fbf3e4] px-4 py-3 text-sm font-bold text-[#0b3d1e]">{{ $store['message'] }} Your cart is saved.</p>
    @endunless

    @if($cartError)
        <p class="mt-8 border-l-4 border-red-600 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">{{ $cartError }}</p>
    @endif

    <div class="mt-10 grid gap-8 lg:grid-cols-[1.1fr_.9fr] lg:gap-12">

        {{-- order summary (first on mobile) --}}
        <aside class="order-first h-fit border border-[#e3cdb3] bg-[#fbf3e4] p-6 sm:p-8 lg:sticky lg:top-28 lg:order-last">
            <h2 class="text-2xl font-extrabold text-[#0b3d1e]">Your order</h2>

            <div class="mt-4 divide-y divide-[#e3cdb3]">
                @forelse($cart as $id => $item)
                    <div wire:key="line-{{ $id }}" class="flex items-center gap-4 py-4">
                        <div class="h-16 w-16 shrink-0 overflow-hidden bg-white">
                            @if(!empty($item['image']))<img src="{{ asset('storage/'.$item['image']) }}" alt="" class="h-full w-full object-cover">@endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-bold text-[#0b3d1e]">{{ $item['name'] }}</p>
                            <p class="text-sm text-[#0b3d1e]/60">Ksh. {{ number_format($item['price'], 0) }}</p>
                            <div class="mt-2 inline-flex items-center border border-[#0b3d1e]/25 bg-white">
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
                    <div class="py-10 text-center">
                        <p class="font-bold text-[#0b3d1e]">Your cart is empty.</p>
                        <a href="/menu" class="mt-4 inline-block rounded-full bg-[#0b3d1e] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#9a521c]">Browse the menu</a>
                    </div>
                @endforelse
            </div>

            @if(count($cart))
                <div class="space-y-2 border-t-2 border-[#0b3d1e] pt-4 text-[#0b3d1e]">
                    <div class="flex items-center justify-between"><span>Subtotal</span><span class="font-bold">Ksh. {{ number_format($subtotal, 0) }}</span></div>
                    <div class="flex items-center justify-between">
                        <span>Delivery</span>
                        <span class="font-bold">{{ $fee > 0 ? 'Ksh. ' . number_format($fee, 0) : 'Free' }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-lg font-extrabold">Total</span>
                        <span class="text-2xl font-extrabold">Ksh. {{ number_format($grandTotal, 0) }}</span>
                    </div>
                </div>
            @endif
        </aside>

        {{-- delivery details --}}
        <form wire:submit="placeOrder" class="h-fit space-y-5 border border-[#e3cdb3] bg-white p-6 sm:p-8" novalidate>
            <h2 class="text-2xl font-extrabold text-[#0b3d1e]">Delivery details</h2>

            <div>
                <label for="customer_name" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Full name</label>
                <input id="customer_name" type="text" wire:model="customer_name" autocomplete="name"
                       class="w-full rounded-xl border border-[#0b3d1e]/25 px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                @error('customer_name')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="customer_phone" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Phone number</label>
                <input id="customer_phone" type="tel" inputmode="tel" wire:model="customer_phone" autocomplete="tel" placeholder="0712 345 678"
                       class="w-full rounded-xl border border-[#0b3d1e]/25 px-4 py-3.5 text-[#0b3d1e] placeholder:text-[#0b3d1e]/40 focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                @error('customer_phone')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="delivery_address" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Delivery location</label>
                <input id="delivery_address" type="text" wire:model="delivery_address" autocomplete="street-address" placeholder="e.g. Highlands Suites, Chania Avenue, Kilimani"
                       class="w-full rounded-xl border border-[#0b3d1e]/25 px-4 py-3.5 text-[#0b3d1e] placeholder:text-[#0b3d1e]/40 focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                @error('delivery_address')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="notes" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Notes <span class="font-normal text-[#0b3d1e]/60">(optional)</span></label>
                <textarea id="notes" rows="2" wire:model="notes" placeholder="e.g. Leave at reception"
                          class="w-full rounded-xl border border-[#0b3d1e]/25 px-4 py-3.5 text-[#0b3d1e] placeholder:text-[#0b3d1e]/40 focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60"></textarea>
                @error('notes')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <p class="mb-2 text-sm font-bold text-[#0b3d1e]">Payment method</p>
                @if(empty($methods))
                    <p class="border-l-4 border-red-600 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">No payment method is available right now. Please call us on {{ config('ovia.phone') }}.</p>
                @else
                    <div class="grid gap-2">
                        @foreach($methods as $key => $label)
                            <label class="flex cursor-pointer items-center gap-3 border border-[#0b3d1e]/25 px-4 py-3.5 transition has-[:checked]:border-[#0b3d1e] has-[:checked]:bg-[#fbf3e4]">
                                <input type="radio" wire:model="payment_method" value="{{ $key }}" class="h-4 w-4 accent-[#0b3d1e]">
                                <span class="font-bold text-[#0b3d1e]">{{ $label }}</span>
                                <span class="ml-auto text-sm text-[#0b3d1e]/60">{{ \App\Models\PaymentSetting::METHOD_HINTS[$key] ?? '' }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('payment_method')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
            </div>

            <button type="submit" wire:loading.attr="disabled" @disabled(empty($cart) || ! $store['open'] || empty($methods))
                    class="w-full rounded-full bg-[#0b3d1e] py-4 font-extrabold text-white transition hover:bg-[#9a521c] disabled:cursor-not-allowed disabled:opacity-50">
                <span wire:loading.remove wire:target="placeOrder">Place order{{ count($cart) ? ' - Ksh. ' . number_format($grandTotal, 0) : '' }}</span>
                <span wire:loading wire:target="placeOrder">Placing order...</span>
            </button>
        </form>
    </div>
</div>