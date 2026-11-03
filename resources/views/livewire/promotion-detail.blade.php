<div class="max-w-6xl mx-auto px-4 py-8">
    <!-- Hero Banner -->
    <div class="w-full h-80 rounded-3xl overflow-hidden mb-12 relative shadow-md">
        @php
            $ext = pathinfo($promotion->media_path, PATHINFO_EXTENSION);
            $isVideo = in_array(strtolower($ext), ['mp4', 'webm', 'mov']);
        @endphp
        
        @if($isVideo)
            <video src="{{ asset('storage/' . $promotion->media_path) }}" autoplay loop muted playsinline class="w-full h-full object-cover"></video>
        @else
            <img src="{{ asset('storage/' . $promotion->media_path) }}" class="w-full h-full object-cover">
        @endif
        
        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
            <div class="text-center text-white">
                <h1 class="text-5xl font-bold mb-2">{{ $promotion->title }}</h1>
                @if($promotion->discount_percentage)
                    <span class="bg-amber-500 text-black px-4 py-1 rounded-full font-bold text-sm uppercase tracking-wide">
                        {{ number_format($promotion->discount_percentage, 0) }}% OFF
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Discounted Items Grid -->
    <h2 class="text-2xl font-bold mb-8 text-green-900">Featured in this Offer</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($promotion->menuItems as $item)
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 relative">
                @if($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-48 object-cover">
                @endif
                
                <div class="p-4">
                    <h3 class="text-lg font-bold mt-1 text-gray-900">{{ $item->name }}</h3>
                    <div class="flex justify-between items-center mt-4">
                        <div class="flex flex-col">
                            <!-- Show strikethrough original price if discounted -->
                            @if($item->active_price < $item->price)
                                <span class="text-xs text-gray-400 line-through">KES {{ number_format($item->price, 0) }}</span>
                            @endif
                            <span class="font-bold text-green-900">KES {{ number_format($item->active_price, 0) }}</span>
                        </div>
                        <button class="bg-amber-900 text-white px-4 py-2 rounded-full text-sm font-medium hover:bg-amber-800 transition-colors">Add</button>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-full">No specific items have been linked to this promotion yet.</p>
        @endforelse
    </div>
</div>