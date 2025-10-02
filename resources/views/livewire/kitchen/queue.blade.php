<x-layouts.app>
<div wire:poll.3000ms class="p-6 space-y-6">
    <h2 class="text-2xl font-bold text-gray-800">Kitchen Queue</h2>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="space-y-4">
            <h3 class="text-xl font-semibold text-gray-800 border-b pb-2">Pending Orders</h3>
            @forelse($pendingOrders as $order)
                <div class="bg-white border-l-4
                    {{ $order->status === 'pending' ? 'border-orange-500' : 'border-blue-500' }}
                    rounded-lg shadow-md p-4 hover:shadow-lg transition">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h4 class="text-lg font-bold text-gray-800">Order #{{ $order->id }}</h4>
                            <p class="text-sm text-gray-600">Table: {{ $order->table_number ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $order->status === 'pending' ? 'bg-orange-100 text-orange-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    @if($order->notes)
                        <div class="bg-yellow-50 border border-yellow-200 rounded p-2 mb-3">
                            <p class="text-sm text-gray-700"><strong>Notes:</strong> {{ $order->notes }}</p>
                        </div>
                    @endif

                    <div class="bg-gray-50 rounded p-3 mb-3">
                        <h5 class="text-sm font-semibold text-gray-700 mb-2">Items:</h5>
                        <ul class="space-y-1">
                            @foreach($order->items as $item)
                                <li class="flex justify-between text-sm">
                                    <span class="text-gray-800">{{ $item->meal->name }} x {{ $item->quantity }}</span>
                                    <span class="text-gray-600">Ksh {{ number_format($item->subtotal, 2) }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="border-t mt-2 pt-2 flex justify-between font-semibold text-gray-800">
                            <span>Total:</span>
                            <span>Ksh {{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        @if($order->status === 'pending')
                            <button wire:click="startPreparing({{ $order->id }})"
                                class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                                Start Preparing
                            </button>
                        @elseif($order->status === 'preparing')
                            <button wire:click="markAsReady({{ $order->id }})"
                                class="flex-1 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition font-medium">
                                Mark as Ready
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-gray-50 rounded-lg p-8 text-center">
                    <p class="text-gray-500">No pending orders at the moment.</p>
                </div>
            @endforelse
        </div>

        <div class="space-y-4">
            <h3 class="text-xl font-semibold text-gray-800 border-b pb-2">Ready for Pickup</h3>
            @forelse($readyOrders as $order)
                <div class="bg-white border-l-4 border-yellow-500 rounded-lg shadow-md p-4 hover:shadow-lg transition">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h4 class="text-lg font-bold text-gray-800">Order #{{ $order->id }}</h4>
                            <p class="text-sm text-gray-600">Table: {{ $order->table_number ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">
                            Ready
                        </span>
                    </div>

                    <div class="bg-gray-50 rounded p-3 mb-3">
                        <h5 class="text-sm font-semibold text-gray-700 mb-2">Items:</h5>
                        <ul class="space-y-1">
                            @foreach($order->items as $item)
                                <li class="flex justify-between text-sm">
                                    <span class="text-gray-800">{{ $item->meal->name }} x {{ $item->quantity }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <button wire:click="markAsCompleted({{ $order->id }})"
                        class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition font-medium">
                        Mark as Completed
                    </button>
                </div>
            @empty
                <div class="bg-gray-50 rounded-lg p-8 text-center">
                    <p class="text-gray-500">No orders ready for pickup.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
</x-layouts.app>
