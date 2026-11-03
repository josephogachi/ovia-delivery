<div class="max-w-6xl mx-auto px-4 py-8">
    
    <!-- Hero Section -->
    <section class="flex flex-col md:flex-row items-center justify-between mb-16 bg-green-900 rounded-3xl p-8 text-white shadow-lg">
        <div class="md:w-1/2 mb-8 md:mb-0">
            <h1 class="text-5xl font-bold mb-4">Order your<br><span class="text-amber-400">Favorite Foods</span></h1>
            <p class="mb-6">Place your food order from your Home and get a delivery at your door in less than 30 mins.</p>
            <div class="relative w-full max-w-md">
                <input type="text" placeholder="Search your location..." class="w-full py-3 px-4 rounded-full text-gray-900 focus:outline-none focus:ring-2 focus:ring-amber-500">
                <button class="absolute right-2 top-2 bg-green-900 text-white p-2 rounded-full hover:bg-green-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </div>
        </div>
        <div class="md:w-1/2 flex justify-center relative">
            <!-- Decorative elements matching the scrapbook style -->
            <div class="w-64 h-64 bg-amber-500 rounded-full absolute -z-10 blur-3xl opacity-20"></div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="mb-16">
        <h2 class="text-2xl font-bold text-center mb-8 text-green-900">Browse Menu Categories</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @forelse($categories as $category)
                <div class="bg-white border border-gray-200 rounded-2xl p-4 flex flex-col items-center shadow-sm hover:shadow-md hover:border-amber-200 transition-all cursor-pointer">
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-16 h-16 object-cover rounded-full mb-3 border-2 border-amber-100">
                    @else
                        <div class="w-16 h-16 bg-green-50 rounded-full mb-3 flex items-center justify-center text-green-800 font-bold">
                            {{ substr($category->name, 0, 1) }}
                        </div>
                    @endif
                    <span class="text-sm font-semibold text-center text-gray-800">{{ $category->name }}</span>
                </div>
            @empty
                <p class="text-gray-500 col-span-full text-center">No categories available yet.</p>
            @endforelse
        </div>
    </section>

    <!-- Menu Items Section -->
    <section>
        <div class="flex justify-between items-end mb-8">
            <h2 class="text-2xl font-bold text-green-900">Popular Dishes</h2>
            <a href="/promotions" class="text-sm font-bold text-amber-600 hover:text-amber-700 underline underline-offset-4">View Active Offers</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($menuItems as $item)
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 relative group hover:shadow-lg transition-all flex flex-col">
                    <div class="h-48 relative overflow-hidden bg-gray-50">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">No Image</div>
                        @endif
                        
                        <!-- Show discount badge if price is reduced by an active promotion -->
                        @if($item->active_price < $item->price)
                            <div class="absolute top-4 right-4 bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">
                                Offer Applied
                            </div>
                        @endif
                    </div>
                    
                    <div class="p-5 flex flex-col flex-grow">
                        <span class="text-xs text-amber-600 font-bold uppercase tracking-wider mb-1">{{ $item->category->name ?? 'Menu' }}</span>
                        <h3 class="text-lg font-bold text-gray-900 leading-tight mb-2">{{ $item->name }}</h3>
                        @if($item->description)
                            <p class="text-sm text-gray-500 line-clamp-2 mb-4">{{ $item->description }}</p>
                        @endif
                        
                        <div class="mt-auto flex justify-between items-center pt-4 border-t border-gray-50">
                            <div class="flex flex-col">
                                @if($item->active_price < $item->price)
                                    <span class="text-xs text-gray-400 line-through">KES {{ number_format($item->price, 0) }}</span>
                                @endif
                                <span class="font-bold text-green-900 text-lg">KES {{ number_format($item->active_price, 0) }}</span>
                            </div>
                            <!-- Livewire Add To Cart Action -->
                            <button wire:click="addToCart({{ $item->id }})" class="bg-amber-900 text-white px-4 py-2 rounded-full text-sm font-bold hover:bg-amber-800 active:scale-95 transition-all shadow-sm">
                                Add
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-full text-center py-8">No menu items available at the moment.</p>
            @endforelse
        </div>
    </section>

</div>