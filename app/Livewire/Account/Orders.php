<div class="mx-auto max-w-5xl px-5 py-12 sm:py-16 lg:px-8">
    <x-account-tabs active="orders" />

    @if(session('success'))
        <p class="mb-6 border-l-4 border-[#f5a524] bg-[#fbf3e4] px-4 py-3 text-sm font-bold text-[#0b3d1e]">{{ session('success') }}</p>
    @endif

    @forelse($orders as $order)
        @php
            $raw    = $order->order_status;
            $status = strtolower((string) (is_object($raw) ? ($raw->value ?? $raw->name ?? '') : $raw));
            $badge  = match (true) {
                $status === 'delivered' || str_contains($status, 'complete') => 'bg-green-100 text-green-800',
                str_contains($status, 'cancel') || str_contains($status, 'fail')      => 'bg-red-100 text-red-800',
                str_contains($status, 'out_for') || str_contains($status, 'prepar') || str_contains($status, 'confirm') || $status === 'new' || $status === 'pending' => 'bg-amber-100 text-amber-800',
                default                                                               => 'bg-gray-100 text-gray-700',
            };
            $total  = $order->total_amount;
        @endphp

        <article wire:key="order-{{ $order->id }}" class="mb-5 border border-[#e3cdb3] bg-white" x-data="{ open: false }">
            <div class="flex flex-wrap items-center justify-between gap-4 p-5 sm:p-6">
                <div>
                    <p class="text-lg font-extrabold text-[#0b3d1e]">Order #{{ $order->getAttribute('order_number') ?? $order->id }}</p>
                    <p class="text-sm text-[#0b3d1e]/60">{{ $order->created_at->format('d M Y, g:i A') }} &middot; Payment {{ $order->payment_status }}</p>
                </div>
                <span class="px-3 py-1 text-xs font-extrabold uppercase tracking-wider {{ $badge }}">{{ $status !== '' ? str_replace('_', ' ', $status) : 'new' }}</span>
                <p class="text-xl font-extrabold text-[#0b3d1e]">Ksh. {{ number_format($total, 0) }}</p>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#e3cdb3] px-5 py-3 sm:px-6">
                <button @click="open = !open" class="text-sm font-bold text-[#9a521c] hover:underline" x-text="open ? 'Hide items' : 'View items ({{ $order->items->count() }})'"></button>
                @if(in_array($order->payment_status, ['pending', 'failed'], true))
                    <a href="{{ route('checkout.pay', $order) }}" class="rounded-full bg-[#f5a524] px-5 py-2 text-sm font-extrabold text-[#0b3d1e] transition hover:bg-amber-300">Pay now</a>
                @endif
                <button wire:click="reorder({{ $order->id }})" wire:loading.attr="disabled" wire:target="reorder({{ $order->id }})"
                        class="rounded-full border border-[#0b3d1e] px-5 py-2 text-sm font-bold text-[#0b3d1e] transition hover:bg-[#0b3d1e] hover:text-white disabled:opacity-60">Order again</button>
            </div>

            <ul x-show="open" x-cloak x-collapse class="divide-y divide-[#e3cdb3]/60 border-t border-[#e3cdb3] px-5 sm:px-6">
                @foreach($order->items as $item)
                    <li class="flex items-center justify-between gap-4 py-3 text-[#0b3d1e]">
                        <span>{{ $item->quantity ?? 1 }} &times; {{ $item->menuItem?->name ?? 'Item' }}</span>
                        <span class="font-semibold">Ksh. {{ number_format($item->unit_price * $item->quantity, 0) }}</span>
                    </li>
                @endforeach
                @if(($order->delivery_fee ?? 0) > 0)
                    <li class="flex items-center justify-between gap-4 py-3 text-[#0b3d1e]"><span>Delivery</span><span class="font-semibold">Ksh. {{ number_format($order->delivery_fee, 0) }}</span></li>
                @endif
            </ul>
        </article>
    @empty
        <div class="border border-[#e3cdb3] bg-[#fbf3e4] px-6 py-16 text-center">
            <p class="text-2xl font-extrabold text-[#0b3d1e]">No orders yet</p>
            <a href="/menu" class="mt-6 inline-block rounded-full bg-[#0b3d1e] px-8 py-3.5 font-bold text-white transition hover:bg-[#9a521c]">Browse the menu</a>
        </div>
    @endforelse

    <div class="mt-8">{{ $orders->links() }}</div>
</div>