<x-filament-widgets::widget>
    <x-filament::section heading="AI business summary" description="{{ $label }}" icon="heroicon-o-sparkles">
        @if(! $enabled)
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Switch this on in <strong>Store settings</strong> by adding an Anthropic API key. You then get a short written briefing with three suggested actions for the week.
            </p>
        @else
            @if($error)
                <p class="mb-3 rounded-lg bg-danger-50 p-3 text-sm font-medium text-danger-700 dark:bg-danger-500/10 dark:text-danger-400">{{ $error }}</p>
            @endif

            @if($html)
                <div class="text-sm leading-relaxed text-gray-700 dark:text-gray-300 [&_p]:my-2 [&_ul]:my-2 [&_ul]:list-disc [&_ul]:pl-5 [&_li]:my-1 [&_strong]:font-semibold [&_strong]:text-gray-950 dark:[&_strong]:text-white">{!! $html !!}</div>
            @else
                <p class="text-sm text-gray-500 dark:text-gray-400">No summary yet for this period.</p>
            @endif

            <div class="mt-4 flex items-center gap-3">
                <x-filament::button wire:click="generate" wire:loading.attr="disabled" size="sm" icon="heroicon-o-arrow-path">
                    <span wire:loading.remove wire:target="generate">{{ $html ? 'Refresh summary' : 'Generate summary' }}</span>
                    <span wire:loading wire:target="generate">Thinking...</span>
                </x-filament::button>
                <span class="text-xs text-gray-400">Made by AI from your totals. Check important decisions yourself.</span>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>