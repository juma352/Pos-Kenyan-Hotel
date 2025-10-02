<x-layouts.app>
<div wire:poll.5000ms class="p-6 space-y-6">
    <h2 class="text-xl font-bold">Kitchen Queue</h2>

    @forelse($orders as $order)
        <div class="border p-4 rounded shadow">
            <h3 class="font-semibold">Order #{{ $order->id }} | Table: {{ $order->table_number ?? 'N/A' }}</h3>
            <ul class="mt-2 space-y-1">
                @foreach($order->items as $item)
                    <li>{{ $item->meal->name }} x {{ $item->quantity }}</li>
                @endforeach
            </ul>
            <button wire:click="markAsReady({{ $order->id }})" class="mt-3 bg-green-600 text-white px-4 py-2 rounded">Mark as Ready</button>
        </div>
    @empty
        <p>No pending orders.</p>
    @endforelse
</div>
</x-layouts.app>
