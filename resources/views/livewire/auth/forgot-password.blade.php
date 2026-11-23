<div class="grid min-h-[calc(100vh-9rem)] lg:grid-cols-2">

    <div class="relative isolate hidden flex-col justify-end overflow-hidden bg-[#0b3d1e] p-14 text-[#fbf3e4] lg:flex">
        <div class="absolute inset-0 -z-10" style="background: linear-gradient(rgba(11,61,30,.88), rgba(11,61,30,.96)), url('{{ asset('images/restaurant.jpg') }}') center/cover no-repeat, #0b3d1e;"></div>
        <span class="absolute right-14 top-14 h-24 w-24 bg-[#f5a524]" aria-hidden="true"></span>
        <h1 class="max-w-md text-6xl font-extrabold uppercase leading-[.95] tracking-tight">Forgot <span class="text-[#f5a524]">password</span></h1>
    </div>

    <div class="flex items-center justify-center px-5 py-14 sm:py-20">
        <div class="w-full max-w-md">
            <h2 class="text-4xl font-extrabold tracking-tight text-[#0b3d1e]">Reset password</h2>
            <span class="mt-3 block h-1 w-14 bg-[#f5a524]"></span>

            @if($message)
                <p class="mt-6 border-l-4 {{ $throttled ? 'border-red-600 bg-red-50 text-red-800' : 'border-[#f5a524] bg-[#fbf3e4] text-[#0b3d1e]' }} px-4 py-3 text-sm font-semibold">{{ $message }}</p>
            @endif

            <form wire:submit="send" class="mt-8 space-y-5" novalidate>
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Email</label>
                    <input id="email" type="email" wire:model="email" autocomplete="email" autofocus
                           class="w-full rounded-xl border border-[#0b3d1e]/25 bg-white px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                    @error('email')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <button type="submit" wire:loading.attr="disabled" class="w-full rounded-full bg-[#0b3d1e] py-4 font-extrabold text-white transition hover:bg-[#9a521c] disabled:opacity-60">
                    <span wire:loading.remove wire:target="send">Send reset link</span>
                    <span wire:loading wire:target="send">Sending...</span>
                </button>
            </form>

            <p class="mt-6 text-sm text-[#0b3d1e]/70">No email on your account? Call <a href="tel:07445567785" class="font-bold text-[#9a521c] hover:underline">07445567785</a> and we will help.</p>
            <p class="mt-6 text-center"><a href="/login" class="font-extrabold text-[#9a521c] hover:underline">Back to login</a></p>
        </div>
    </div>
</div>