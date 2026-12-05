@props(['title', 'description' => null])

<x-layouts.app :title="$title . ' - Ovia'" :description="$description">
    <style>
        .legal h2 { margin: 2.4rem 0 .6rem; font-size: 1.5rem; font-weight: 800; color: #0b3d1e; }
        .legal p, .legal li { line-height: 1.75; color: rgba(11,61,30,.85); }
        .legal p { margin: .7rem 0; }
        .legal ul { margin: .7rem 0; padding-left: 1.4rem; list-style: disc; }
        .legal li { margin: .3rem 0; }
        .legal a { color: #9a521c; text-decoration: underline; }
        .legal table { width: 100%; margin: 1rem 0; border-collapse: collapse; font-size: .95rem; }
        .legal th, .legal td { padding: .7rem .8rem; text-align: left; vertical-align: top; border-bottom: 1px solid #e3cdb3; }
        .legal th { color: #0b3d1e; font-weight: 800; background: #fbf3e4; }
        .legal .scroll { overflow-x: auto; }
    </style>

    <div class="mx-auto max-w-3xl px-5 py-12 sm:py-16">
        <h1 class="text-4xl font-extrabold tracking-tight text-[#0b3d1e] sm:text-5xl">{{ $title }}</h1>
        <span class="mt-4 block h-1 w-14 bg-[#f5a524]"></span>
        <p class="mt-4 text-sm font-bold uppercase tracking-[.2em] text-[#9a521c]">Last updated {{ config('ovia.legal_updated') }}</p>

        <div class="legal mt-6">
            {{ $slot }}
        </div>
    </div>
</x-layouts.app>