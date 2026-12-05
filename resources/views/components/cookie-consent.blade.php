@php $analyticsId = config('ovia.analytics_id'); @endphp

<div x-data="{
        key: 'ovia_consent', id: @js($analyticsId), show: false, panel: false, analytics: false,
        init() {
            let saved = null;
            try { saved = JSON.parse(localStorage.getItem(this.key)); } catch (e) {}
            if (saved) { this.analytics = !!saved.analytics; this.load(); } else { this.show = true; }
            window.addEventListener('open-cookie-settings', () => { this.panel = true; });
        },
        save(allow) {
            const was = this.analytics;
            this.analytics = allow;
            try { localStorage.setItem(this.key, JSON.stringify({ v: 1, analytics: allow, at: Date.now() })); } catch (e) {}
            this.show = false; this.panel = false;
            if (allow) this.load(); else if (was) this.unload();
        },
        load() {
            if (!this.id || !this.analytics || window.__oviaGa) return;
            window.__oviaGa = true;
            const s = document.createElement('script');
            s.async = true; s.src = 'https://www.googletagmanager.com/gtag/js?id=' + this.id;
            document.head.appendChild(s);
            window.dataLayer = window.dataLayer || [];
            window.gtag = function () { dataLayer.push(arguments); };
            gtag('js', new Date()); gtag('config', this.id);
        },
        unload() {
            document.cookie.split(';').forEach(c => {
                const name = c.split('=')[0].trim();
                if (name.startsWith('_ga')) document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
            });
            location.reload();
        }
     }">

    {{-- first-visit notice --}}
    <div x-show="show" x-cloak x-transition.opacity.duration.300ms
         class="fixed inset-x-4 bottom-4 z-[75] border border-[#e3cdb3] bg-white p-5 shadow-2xl sm:right-auto sm:max-w-md" role="dialog" aria-label="Cookies">
        @if($analyticsId)
            <p class="text-sm text-[#0b3d1e]/80">We use essential cookies to keep the site working, and optional analytics cookies to help us improve it. Read our <a href="/cookies" class="font-bold text-[#9a521c] underline">cookie policy</a>.</p>
            <div class="mt-4 flex flex-wrap gap-3">
                <button type="button" @click="save(false)" class="rounded-full border border-[#0b3d1e] px-5 py-2.5 text-sm font-bold text-[#0b3d1e] transition hover:bg-[#0b3d1e] hover:text-white">Essential only</button>
                <button type="button" @click="save(true)" class="rounded-full bg-[#0b3d1e] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#9a521c]">Accept all</button>
            </div>
        @else
            <p class="text-sm text-[#0b3d1e]/80">We only use essential cookies, to keep you logged in and remember your cart. Read our <a href="/cookies" class="font-bold text-[#9a521c] underline">cookie policy</a>.</p>
            <button type="button" @click="save(false)" class="mt-4 rounded-full bg-[#0b3d1e] px-6 py-2.5 text-sm font-bold text-white transition hover:bg-[#9a521c]">Got it</button>
        @endif
    </div>

    {{-- settings --}}
    <div x-show="panel" x-cloak class="fixed inset-0 z-[85] grid place-items-center bg-black/50 p-5" role="dialog" aria-modal="true" aria-label="Cookie settings" @keydown.escape.window="panel = false">
        <div @click.outside="panel = false" class="w-full max-w-md bg-white p-6 shadow-2xl">
            <h3 class="text-2xl font-extrabold text-[#0b3d1e]">Cookie settings</h3>
            <span class="mt-3 block h-1 w-12 bg-[#f5a524]"></span>

            <div class="mt-5 divide-y divide-[#e3cdb3]">
                <div class="py-4">
                    <div class="flex items-center justify-between gap-4">
                        <p class="font-bold text-[#0b3d1e]">Essential</p>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#9a521c]">Always on</span>
                    </div>
                    <p class="mt-1 text-sm text-[#0b3d1e]/70">Keep you logged in, remember your cart and protect forms. The site cannot work without them.</p>
                </div>

                @if($analyticsId)
                    <div class="py-4">
                        <label class="flex cursor-pointer items-center justify-between gap-4">
                            <span class="font-bold text-[#0b3d1e]">Analytics</span>
                            <input type="checkbox" x-model="analytics" class="h-5 w-5 accent-[#0b3d1e]">
                        </label>
                        <p class="mt-1 text-sm text-[#0b3d1e]/70">Anonymous statistics about how the site is used, so we can improve it.</p>
                    </div>
                @endif
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                @if($analyticsId)
                    <button type="button" @click="save(analytics)" class="rounded-full bg-[#0b3d1e] px-6 py-3 font-bold text-white transition hover:bg-[#9a521c]">Save choices</button>
                @endif
                <button type="button" @click="panel = false" class="rounded-full border border-[#0b3d1e] px-6 py-3 font-bold text-[#0b3d1e] transition hover:bg-[#0b3d1e] hover:text-white">Close</button>
            </div>
            <p class="mt-4 text-xs text-[#0b3d1e]/60">More in our <a href="/cookies" class="font-bold text-[#9a521c] underline">cookie policy</a>.</p>
        </div>
    </div>
</div>