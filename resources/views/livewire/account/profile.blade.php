<div class="mx-auto max-w-5xl px-5 py-12 sm:py-16 lg:px-8">
    <x-account-tabs active="profile" />

    <div class="grid gap-8 lg:grid-cols-2">

        {{-- details --}}
        <form wire:submit="updateDetails" class="space-y-5 border border-[#e3cdb3] bg-white p-6 sm:p-8" novalidate>
            <h2 class="text-2xl font-extrabold text-[#0b3d1e]">Your details</h2>

            <div>
                <label for="name" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Full name</label>
                <input id="name" type="text" wire:model="name" autocomplete="name"
                       class="w-full rounded-xl border border-[#0b3d1e]/25 px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                @error('name')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="phone" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Phone number</label>
                <input id="phone" type="tel" inputmode="tel" wire:model="phone" autocomplete="tel"
                       class="w-full rounded-xl border border-[#0b3d1e]/25 px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                @error('phone')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Email <span class="font-normal text-[#0b3d1e]/60">(optional)</span></label>
                <input id="email" type="email" wire:model="email" autocomplete="email"
                       class="w-full rounded-xl border border-[#0b3d1e]/25 px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                @error('email')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" wire:loading.attr="disabled" class="rounded-full bg-[#0b3d1e] px-8 py-3.5 font-extrabold text-white transition hover:bg-[#9a521c] disabled:opacity-60">
                    <span wire:loading.remove wire:target="updateDetails">Save changes</span>
                    <span wire:loading wire:target="updateDetails">Saving...</span>
                </button>
                @if($detailsSaved)<span class="text-sm font-bold text-green-700">Saved</span>@endif
            </div>
        </form>

        {{-- password --}}
        <form wire:submit="updatePassword" class="space-y-5 border border-[#e3cdb3] bg-white p-6 sm:p-8" novalidate x-data="{ show: false }">
            <h2 class="text-2xl font-extrabold text-[#0b3d1e]">Change password</h2>

            <div>
                <label for="current_password" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Current password</label>
                <input id="current_password" :type="show ? 'text' : 'password'" wire:model="current_password" autocomplete="current-password"
                       class="w-full rounded-xl border border-[#0b3d1e]/25 px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                @error('current_password')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">New password</label>
                <input id="password" :type="show ? 'text' : 'password'" wire:model="password" autocomplete="new-password"
                       class="w-full rounded-xl border border-[#0b3d1e]/25 px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
                @error('password')<p class="mt-1.5 text-sm font-semibold text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-bold text-[#0b3d1e]">Confirm new password</label>
                <input id="password_confirmation" :type="show ? 'text' : 'password'" wire:model="password_confirmation" autocomplete="new-password"
                       class="w-full rounded-xl border border-[#0b3d1e]/25 px-4 py-3.5 text-[#0b3d1e] focus:border-[#0b3d1e] focus:outline-none focus:ring-2 focus:ring-[#f5a524]/60">
            </div>

            <label class="flex items-center gap-2 text-sm text-[#0b3d1e]"><input type="checkbox" x-model="show" class="h-4 w-4 accent-[#0b3d1e]"> Show passwords</label>

            <div class="flex items-center gap-4">
                <button type="submit" wire:loading.attr="disabled" class="rounded-full bg-[#0b3d1e] px-8 py-3.5 font-extrabold text-white transition hover:bg-[#9a521c] disabled:opacity-60">
                    <span wire:loading.remove wire:target="updatePassword">Update password</span>
                    <span wire:loading wire:target="updatePassword">Updating...</span>
                </button>
                @if($passwordSaved)<span class="text-sm font-bold text-green-700">Password updated</span>@endif
            </div>
        </form>
    </div>
</div>