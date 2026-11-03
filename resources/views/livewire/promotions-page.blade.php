<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-green-900 mb-8">Current Offers & Promotions</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @foreach($promotions as $promo)
            <a href="/promotions/{{ $promo->id }}" class="block rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow border border-gray-100 group relative">
                @php
                    $ext = pathinfo($promo->media_path, PATHINFO_EXTENSION);
                    $isVideo = in_array(strtolower($ext), ['mp4', 'webm', 'mov']);
                @endphp
                
                <div class="h-64 w-full bg-gray-100">
                    @if($isVideo)
                        <video src="{{ asset('storage/' . $promo->media_path) }}" autoplay loop muted playsinline class="w-full h-full object-cover"></video>
                    @else
                        <img src="{{ asset('storage/' . $promo->media_path) }}" alt="{{ $promo->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @endif
                </div>
                
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-6 text-white">
                    <h2 class="text-2xl font-bold">{{ $promo->title }}</h2>
                    @if($promo->discount_percentage)
                        <p class="text-amber-400 font-semibold">{{ number_format($promo->discount_percentage, 0) }}% OFF selected items</p>
                    @endif
                </div>
            </a>
        @endforeach
    </div>
</div>