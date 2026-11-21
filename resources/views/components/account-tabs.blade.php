@props(['active' => 'profile'])

<div class="mb-10">
    <p class="text-sm font-bold uppercase tracking-[.25em] text-[#9a521c]">Hi, {{ auth('customer')->user()->firstName() }}</p>
    <h1 class="mt-2 text-4xl font-extrabold tracking-tight text-[#0b3d1e] sm:text-5xl">My account</h1>

    <nav class="mt-8 flex gap-8 border-b border-[#0b3d1e]/15" aria-label="Account">
        @foreach(['profile' => ['Profile', '/account'], 'orders' => ['My orders', '/account/orders']] as $key => [$label, $href])
            <a href="{{ $href }}" wire:navigate
               class="-mb-px border-b-2 pb-3 text-base font-bold transition-colors {{ $active === $key ? 'border-[#f5a524] text-[#0b3d1e]' : 'border-transparent text-[#0b3d1e]/60 hover:text-[#0b3d1e]' }}">{{ $label }}</a>
        @endforeach
        <form method="POST" action="/logout" class="ml-auto">
            @csrf
            <button class="pb-3 text-base font-bold text-[#9a521c] hover:underline">Logout</button>
        </form>
    </nav>
</div>