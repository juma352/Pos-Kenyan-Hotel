<x-layouts.app>
<div class="p-6 space-y-6">
    <h2 class="text-xl font-bold">Cashier Order Screen</h2>

    <input type="text" wire:model.debounce.500ms="search" placeholder="Search meals..." class="w-full p-2 border rounded">

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mt-4">
        @foreach($meals as $meal)
            <div class="border p-3 rounded shadow">
                <h3 class="font-semibold">{{ $meal->name }}</h3>
                <p>Ksh {{ number_format($meal->price, 2) }}</p>
                <button wire:click="addToCart({{ $meal->id }})" class="mt-2 bg-blue-600 text-white px-3 py-1 rounded">Add</button>
            </div>
        @endforeach
    </div>

    <div class="mt-6 border-t pt-4">
        <h3 class="text-lg font-bold">Cart</h3>
        @forelse($cart as $id => $item)
            <div class="flex justify-between items-center py-2 border-b">
                <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                <span>Ksh {{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                <button wire:click="removeFromCart({{ $id }})" class="text-red-500 ml-4">Remove</button>
            </div>
        @empty
            <p>No items in cart.</p>
        @endforelse

        <div class="mt-4">
            <input type="text" wire:model="table_number" placeholder="Table number (optional)" class="p-2 border rounded w-full">
            <p class="mt-2 font-bold">Total: Ksh {{ number_format($this->total, 2) }}</p>
            <button wire:click="checkout" class="mt-3 bg-green-600 text-white px-4 py-2 rounded">Checkout</button>
        </div>

        @if (session()->has('success'))
            <div class="mt-4 bg-green-100 text-green-800 p-2 rounded">
                {{ session('success') }}
            </div>
        @endif
    </div>
</div>
</x-layouts.app>