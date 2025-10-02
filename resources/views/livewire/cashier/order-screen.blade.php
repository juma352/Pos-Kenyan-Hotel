<x-layouts.app>
<div class="p-6 space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">Cashier Order Screen</h2>
        <a href="{{ route('orders.history') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
            Order History
        </a>
    </div>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white p-4 rounded-lg shadow-md">
                <div class="flex gap-4 mb-4">
                    <input type="text" wire:model.debounce.300ms="search" placeholder="Search meals..."
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <select wire:model="selectedCategory"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @forelse($meals as $meal)
                    <div class="bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                        @if($meal->image)
                            <img src="{{ $meal->image }}" alt="{{ $meal->name }}" class="w-full h-32 object-cover">
                        @else
                            <div class="w-full h-32 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400">No Image</span>
                            </div>
                        @endif
                        <div class="p-3">
                            <h3 class="font-semibold text-gray-800 truncate">{{ $meal->name }}</h3>
                            @if($meal->description)
                                <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $meal->description }}</p>
                            @endif
                            <div class="flex justify-between items-center mt-2">
                                <span class="text-blue-600 font-bold">Ksh {{ number_format($meal->price, 2) }}</span>
                                <span class="text-xs text-gray-500">Stock: {{ $meal->stock }}</span>
                            </div>
                            <button wire:click="addToCart({{ $meal->id }})"
                                class="mt-2 w-full bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 md:col-span-3 text-center py-8 text-gray-500">
                        No meals available matching your criteria.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-lg shadow-md sticky top-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Cart</h3>

                <div class="space-y-3 mb-4 max-h-96 overflow-y-auto">
                    @forelse($cart as $id => $item)
                        <div class="flex justify-between items-center py-2 border-b">
                            <div class="flex-1">
                                <span class="font-medium text-gray-800 block">{{ $item['name'] }}</span>
                                <div class="flex items-center gap-2 mt-1">
                                    <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] - 1 }})"
                                        class="bg-gray-200 text-gray-700 px-2 py-1 rounded hover:bg-gray-300 text-sm">-</button>
                                    <span class="text-sm font-medium">{{ $item['quantity'] }}</span>
                                    <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] + 1 }})"
                                        class="bg-gray-200 text-gray-700 px-2 py-1 rounded hover:bg-gray-300 text-sm">+</button>
                                </div>
                            </div>
                            <div class="text-right ml-4">
                                <span class="font-semibold text-gray-800 block">Ksh {{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                <button wire:click="removeFromCart({{ $id }})" class="text-red-500 hover:text-red-700 text-sm">Remove</button>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No items in cart.</p>
                    @endforelse
                </div>

                @if(count($cart) > 0)
                    <div class="border-t pt-4 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Table Number *</label>
                            <input type="text" wire:model="table_number" placeholder="e.g., Table 5"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('table_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                            <textarea wire:model="notes" placeholder="Any special requests..."
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" rows="2"></textarea>
                        </div>

                        <div class="bg-gray-50 p-3 rounded-lg">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-semibold text-gray-700">Total:</span>
                                <span class="text-2xl font-bold text-blue-600">Ksh {{ number_format($this->total, 2) }}</span>
                            </div>
                        </div>

                        <button wire:click="checkout"
                            class="w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 transition font-bold text-lg">
                            Place Order
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
</x-layouts.app>
