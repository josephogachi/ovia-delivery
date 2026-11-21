<div class="grid min-h-[calc(100vh-9rem)] lg:grid-cols-2">

    <div class="relative isolate hidden flex-col justify-end overflow-hidden bg-[#0b3d1e] p-14 text-[#fbf3e4] lg:flex">
        <div class="absolute inset-0 -z-10" style="background: linear-gradient(rgba(11,61,30,.88), rgba(11,61,30,.96)), url('{{ asset('images/restaurant.jpg') }}') center/cover no-repeat, #0b3d1e;"></div>
        <span class="absolute right-14 top-14 h-24 w-24 bg-[#f5a524]" aria-hidden="true"></span>
        <h1 class="max-w-md text-6xl font-extrabold uppercase leading-[.95] tracking-tight">Join <span class="text-[#f5a524]">Ovia</span></h1>
        <p class="mt-5 max-w-sm text-lg text-[#f1d9b5]">Create an account to place your order.</p>
    </div>

    <div class="flex items-center justify-center px-5 py-14 sm:py-20">
        <div class="w-full max-w-md">
            <h2 class="text-4xl font-extrabold tracking-tight text-[#0b3d1e]">Create account</h2>
            <span class="mt-3 block h-1 w-14 bg-[#f5a524]"></span>

            <form wire:submit="register" class="mt-8 space-y-5" novalidate>
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Full name</label>
                    <input id="name" type="text" wire:model="name" autocomplete="name" autofocus
                           class="w-full rounded-xl border border-[#0b3d1e]/25 bg-white px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                    @error('name')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Phone number</label>
                    <input id="phone" type="tel" inputmode="tel" wire:model="phone" autocomplete="tel" placeholder="0712 345 678"
                           class="w-full rounded-xl border border-[#0b3d1e]/25 bg-white px-4 py-3.5 text-[#0b3d1e] placeholder:text-[#0b3d1e]/40 focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                    @error('phone')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Email <span class="font-normal text-[#0b3d1e]/60">(optional)</span></label>
                    <input id="email" type="email" wire:model="email" autocomplete="email"
                           class="w-full rounded-xl border border-[#0b3d1e]/25 bg-white px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                    @error('email')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2" x-data="{ show: false }">
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Password</label>
                        <input id="password" :type="show ? 'text' : 'password'" wire:model="password" autocomplete="new-password"
                               class="w-full rounded-xl border border-[#0b3d1e]/25 bg-white px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                        @error('password')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Confirm password</label>
                        <input id="password_confirmation" :type="show ? 'text' : 'password'" wire:model="password_confirmation" autocomplete="new-password"
                               class="w-full rounded-xl border border-[#0b3d1e]/25 bg-white px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-[#0b3d1e] sm:col-span-2">
                        <input type="checkbox" x-model="show" class="h-4 w-4 accent-[#0b3d1e]"> Show passwords
                    </label>
                </div>

                <button type="submit" wire:loading.attr="disabled" class="w-full rounded-full bg-[#0b3d1e] py-4 font-extrabold text-white transition hover:bg-[#9a521c] active:scale-[.99] disabled:opacity-60">
                    <span wire:loading.remove wire:target="register">Create account</span>
                    <span wire:loading wire:target="register">Creating...</span>
                </button>
            </form>

            <p class="mt-8 text-center text-[#0b3d1e]/80">Already have an account? <a href="/login" class="font-extrabold text-[#9a521c] hover:underline">Login</a></p>
        </div>
    </div>
</div>