<div class="grid min-h-[calc(100vh-9rem)] lg:grid-cols-2">

    {{-- brand panel --}}
    <div class="relative isolate hidden flex-col justify-end overflow-hidden bg-[#0b3d1e] p-14 text-[#fbf3e4] lg:flex">
        <div class="absolute inset-0 -z-10" style="background: linear-gradient(rgba(11,61,30,.88), rgba(11,61,30,.96)), url('{{ asset('images/rooftopview.jpg') }}') center/cover no-repeat, #0b3d1e;"></div>
        <span class="absolute right-14 top-14 h-24 w-24 bg-[#f5a524]" aria-hidden="true"></span>
        <h1 class="max-w-md text-6xl font-extrabold uppercase leading-[.95] tracking-tight">Welcome <span class="text-[#f5a524]">back</span></h1>
        <p class="mt-5 max-w-sm text-lg text-[#f1d9b5]">Log in to order your favorite foods.</p>
    </div>

    {{-- form --}}
    <div class="flex items-center justify-center px-5 py-14 sm:py-20">
        <div class="w-full max-w-md">
            <h2 class="text-4xl font-extrabold tracking-tight text-[#0b3d1e]">Login</h2>
            <span class="mt-3 block h-1 w-14 bg-[#f5a524]"></span>

            @if(session('status'))
                <p class="mt-6 border-l-4 border-[#f5a524] bg-[#fbf3e4] px-4 py-3 text-sm font-semibold text-[#0b3d1e]">{{ session('status') }}</p>
            @endif

            <form wire:submit="login" class="mt-8 space-y-5" novalidate>
                <div>
                    <label for="identifier" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Phone number or email</label>
                    <input id="identifier" type="text" wire:model="identifier" autocomplete="username" autofocus
                           class="w-full rounded-xl border border-[#0b3d1e]/25 bg-white px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                    @error('identifier')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <div x-data="{ show: false }">
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="password" class="block text-sm font-bold text-[#0b3d1e]">Password</label>
                        <a href="/forgot-password" class="text-sm font-bold text-[#9a521c] hover:underline">Forgot password?</a>
                    </div>
                    <div class="relative">
                        <input id="password" :type="show ? 'text' : 'password'" wire:model="password" autocomplete="current-password"
                               class="w-full rounded-xl border border-[#0b3d1e]/25 bg-white py-3.5 pl-4 pr-20 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                        <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 px-2 text-sm font-bold text-[#9a521c]" x-text="show ? 'Hide' : 'Show'"></button>
                    </div>
                    @error('password')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-[#0b3d1e]">
                    <input type="checkbox" wire:model="remember" class="h-4 w-4 accent-[#0b3d1e]"> Keep me logged in
                </label>

                <button type="submit" wire:loading.attr="disabled" class="w-full rounded-full bg-[#0b3d1e] py-4 font-extrabold text-white transition hover:bg-[#9a521c] active:scale-[.99] disabled:opacity-60">
                    <span wire:loading.remove wire:target="login">Login</span>
                    <span wire:loading wire:target="login">Logging in...</span>
                </button>
            </form>

            <p class="mt-8 text-center text-[#0b3d1e]/80">New to Ovia? <a href="/register" class="font-extrabold text-[#9a521c] hover:underline">Create an account</a></p>
        </div>
    </div>
</div>