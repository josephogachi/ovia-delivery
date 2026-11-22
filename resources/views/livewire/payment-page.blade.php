@php
    $waiting = $order->payment_status === 'pending' && $order->checkout_request_id;
    $failed  = $order->payment_status === 'failed';
    $canResend = $waiting && $order->payment_requested_at && $order->payment_requested_at->lt(now()->subSeconds(45));
@endphp

<div class="mx-auto max-w-xl px-5 py-12 sm:py-16" @if($waiting) wire:poll.4s="check" @endif>
    <h1 class="text-4xl font-extrabold tracking-tight text-[#0b3d1e] sm:text-5xl">Pay with M-Pesa</h1>
    <span class="mt-4 block h-1 w-14 bg-[#f5a524]"></span>

    <div class="mt-10 border border-[#e3cdb3] bg-white p-6 sm:p-8">
        <div class="flex items-center justify-between border-b border-[#e3cdb3] pb-5">
            <div>
                <p class="text-sm font-bold uppercase tracking-[.2em] text-[#9a521c]">Order #{{ $order->id }}</p>
                <p class="mt-1 text-[#0b3d1e]/70">{{ $order->items()->count() }} item(s)</p>
            </div>
            <p class="text-3xl font-extrabold text-[#0b3d1e]">Ksh. {{ number_format($order->total_amount, 0) }}</p>
        </div>

        @if($waiting)
            <div class="flex items-center gap-4 py-8">
                <span class="h-10 w-10 shrink-0 animate-spin rounded-full border-4 border-[#0b3d1e]/15 border-t-[#f5a524]"></span>
                <div>
                    <p class="font-extrabold text-[#0b3d1e]">Check your phone</p>
                    <p class="text-sm text-[#0b3d1e]/70">Enter your M-Pesa PIN on the prompt sent to {{ $phone }}.</p>
                </div>
            </div>
        @elseif($failed)
            <p class="my-6 border-l-4 border-red-600 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">{{ $order->payment_note ?: 'Payment was not completed.' }}</p>
        @endif

        @if($notice)
            <p class="my-6 border-l-4 border-red-600 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">{{ $notice }}</p>
        @endif

        <form wire:submit="sendPrompt" class="space-y-4 {{ $waiting ? 'border-t border-[#e3cdb3] pt-6' : 'pt-6' }}" novalidate>
            <div>
                <label for="phone" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">M-Pesa phone number</label>
                <input id="phone" type="tel" inputmode="tel" wire:model="phone" placeholder="0712 345 678"
                       class="w-full rounded-xl border border-[#0b3d1e]/25 px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                @error('phone')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
            </div>

            @if(! $waiting || $canResend)
                <button type="submit" wire:loading.attr="disabled" class="w-full rounded-full bg-[#0b3d1e] py-4 font-extrabold text-white transition hover:bg-[#9a521c] disabled:opacity-60">
                    <span wire:loading.remove wire:target="sendPrompt">{{ $waiting ? 'Send the prompt again' : ($failed ? 'Try again' : 'Send M-Pesa prompt') }}</span>
                    <span wire:loading wire:target="sendPrompt">Sending...</span>
                </button>
            @endif
        </form>

        @if(app()->isLocal())
            <button wire:click="simulate" class="mt-4 w-full border border-dashed border-[#0b3d1e]/40 py-3 text-sm font-bold text-[#0b3d1e]/70 hover:bg-[#fbf3e4]">Simulate successful payment (local only)</button>
        @endif
    </div>

    <p class="mt-6 text-center text-sm"><a href="/account/orders" class="font-bold text-[#9a521c] hover:underline">Pay later from My orders</a></p>
</div>