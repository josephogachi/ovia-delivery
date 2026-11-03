<div class="max-w-6xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-2 gap-12">
    
    <!-- Checkout Form -->
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
        <h2 class="text-2xl font-bold text-green-900 mb-6">Delivery Details</h2>
        
        <form wire:submit.prevent="placeOrder" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" wire:model="customer_name" class="w-full py-3 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-amber-600" placeholder="e.g., Joseph Ogachi">
                @error('customer_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">M-Pesa Phone Number</label>
                <input type="text" wire:model="customer_phone" class="w-full py-3 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-amber-600" placeholder="07XX XXX XXX">
                @error('customer_phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Location</label>
                <input type="text" wire:model="delivery_address" class="w-full py-3 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-amber-600" placeholder="e.g., Highlands Suites, Chania Avenue, Kilimani">
                @error('delivery_address') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Notes (Optional)</label>
                <textarea wire:model="notes" class="w-full py-3 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-amber-600" rows="2" placeholder="e.g., Leave at reception"></textarea>
            </div>

            <button type="submit" class="w-full bg-green-900 text-white font-bold py-4 rounded-xl hover:bg-green-800 transition-colors shadow-md">
                Confirm Order & Pay
            </button>
        </form>
    </div>

    <!-- Order Summary -->
    <div class="bg-amber-50 p-8 rounded-3xl border border-amber-100 h-fit">
        <h2 class="text-2xl font-bold text-amber-900 mb-6">Order Summary</h2>
        
        <div class="space-y-4 mb-6 divide-y divide-amber-200">
            @forelse($cart as $id => $item)
                <div class="py-4 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900">{{ $item['name'] }}</h4>
                        <p class="text-sm text-gray-600">Qty: {{ $item['quantity'] }} x KES {{ number_format($item['price'], 0) }}</p>
                    </div>
                    <span class="font-bold text-green-900">KES {{ number_format($item['price'] * $item['quantity'], 0) }}</span>
                </div>
            @empty
                <p class="text-gray-500 py-4">Your cart is empty.</p>
            @endforelse
        </div>
        
        <div class="border-t-2 border-amber-200 pt-4 flex justify-between items-center">
            <span class="text-xl font-bold text-gray-900">Total</span>
            <span class="text-2xl font-bold text-green-900">KES {{ number_format($total, 0) }}</span>
        </div>
    </div>
</div>