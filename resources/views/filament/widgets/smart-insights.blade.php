<x-filament-widgets::widget>
    <x-filament::section heading="Smart insights" description="{{ $label }}" icon="heroicon-o-light-bulb">
        @forelse($insights as $insight)
            @php
                $color = match ($insight['tone']) { 'good' => 'text-success-600', 'warn' => 'text-danger-600', default => 'text-gray-500' };
            @endphp
            <div class="flex gap-3 border-b border-gray-100 py-3 last:border-0 dark:border-white/10">
                <x-filament::icon :icon="$insight['icon']" class="mt-0.5 h-6 w-6 shrink-0 {{ $color }}" />
                <div>
                    <p class="font-semibold text-gray-950 dark:text-white">{{ $insight['title'] }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $insight['text'] }}</p>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-500">Not enough data yet.</p>
        @endforelse
    </x-filament::section>
</x-filament-widgets::widget>