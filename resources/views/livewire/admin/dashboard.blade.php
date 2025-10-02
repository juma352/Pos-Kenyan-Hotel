<x-layouts.app>
    <div class="p-6 space-y-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">Admin Dashboard</h2>
            <a href="{{ route('orders.history') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                View All Orders
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-500">
                <h3 class="text-gray-500 text-sm font-semibold uppercase">Total Orders</h3>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalOrders }}</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-500">
                <h3 class="text-gray-500 text-sm font-semibold uppercase">Total Revenue</h3>
                <p class="text-3xl font-bold text-gray-800 mt-2">Ksh {{ number_format($totalRevenue, 2) }}</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-yellow-500">
                <h3 class="text-gray-500 text-sm font-semibold uppercase">Today's Orders</h3>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $todayOrders }}</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-purple-500">
                <h3 class="text-gray-500 text-sm font-semibold uppercase">Today's Revenue</h3>
                <p class="text-3xl font-bold text-gray-800 mt-2">Ksh {{ number_format($todayRevenue, 2) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-orange-50 p-4 rounded-lg shadow border-l-4 border-orange-500">
                <h4 class="text-sm font-semibold text-gray-600">Pending</h4>
                <p class="text-2xl font-bold text-orange-600">{{ $pendingOrders }}</p>
            </div>

            <div class="bg-blue-50 p-4 rounded-lg shadow border-l-4 border-blue-500">
                <h4 class="text-sm font-semibold text-gray-600">Preparing</h4>
                <p class="text-2xl font-bold text-blue-600">{{ $preparingOrders }}</p>
            </div>

            <div class="bg-yellow-50 p-4 rounded-lg shadow border-l-4 border-yellow-500">
                <h4 class="text-sm font-semibold text-gray-600">Ready</h4>
                <p class="text-2xl font-bold text-yellow-600">{{ $readyOrders }}</p>
            </div>

            <div class="bg-green-50 p-4 rounded-lg shadow border-l-4 border-green-500">
                <h4 class="text-sm font-semibold text-gray-600">Completed</h4>
                <p class="text-2xl font-bold text-green-600">{{ $completedOrders }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Top Selling Meals</h3>
                @forelse($topSellingMeals as $meal)
                    <div class="flex justify-between items-center py-2 border-b">
                        <div>
                            <span class="font-semibold">{{ $meal->name }}</span>
                            <span class="text-sm text-gray-500 ml-2">({{ $meal->category->name }})</span>
                        </div>
                        <span class="text-blue-600 font-semibold">{{ $meal->total_quantity }} sold</span>
                    </div>
                @empty
                    <p class="text-gray-500">No sales data yet.</p>
                @endforelse
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Recent Orders</h3>
                <div class="space-y-2 max-h-96 overflow-y-auto">
                    @forelse($recentOrders as $order)
                        <div class="flex justify-between items-center py-2 border-b">
                            <div>
                                <span class="font-semibold">Order #{{ $order->id }}</span>
                                <span class="text-sm text-gray-500 ml-2">Table: {{ $order->table_number ?? 'N/A' }}</span>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold">Ksh {{ number_format($order->total, 2) }}</p>
                                <span class="text-xs px-2 py-1 rounded
                                    {{ $order->status === 'pending' ? 'bg-orange-100 text-orange-800' : '' }}
                                    {{ $order->status === 'preparing' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $order->status === 'ready' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $order->status === 'canceled' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">No orders yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        @if($lowStockMeals->count() > 0 || $outOfStockMeals->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @if($lowStockMeals->count() > 0)
            <div class="bg-yellow-50 p-6 rounded-lg shadow-md border-l-4 border-yellow-500">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Low Stock Alert</h3>
                @foreach($lowStockMeals as $meal)
                    <div class="flex justify-between items-center py-2 border-b border-yellow-200">
                        <div>
                            <span class="font-semibold">{{ $meal->name }}</span>
                            <span class="text-sm text-gray-500 ml-2">({{ $meal->category->name }})</span>
                        </div>
                        <span class="text-yellow-700 font-semibold">{{ $meal->stock }} left</span>
                    </div>
                @endforeach
            </div>
            @endif

            @if($outOfStockMeals->count() > 0)
            <div class="bg-red-50 p-6 rounded-lg shadow-md border-l-4 border-red-500">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Out of Stock</h3>
                @foreach($outOfStockMeals as $meal)
                    <div class="flex justify-between items-center py-2 border-b border-red-200">
                        <div>
                            <span class="font-semibold">{{ $meal->name }}</span>
                            <span class="text-sm text-gray-500 ml-2">({{ $meal->category->name }})</span>
                        </div>
                        <span class="text-red-700 font-semibold">Out of stock</span>
                    </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
            <a href="{{ route('admin.categories') }}" class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition border-l-4 border-blue-500">
                <h3 class="text-lg font-semibold text-gray-800">Manage Categories</h3>
                <p class="text-gray-600 mt-2">View and manage meal categories.</p>
            </a>
            <a href="{{ route('admin.meals') }}" class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition border-l-4 border-green-500">
                <h3 class="text-lg font-semibold text-gray-800">Manage Meals</h3>
                <p class="text-gray-600 mt-2">View and manage meal inventory.</p>
            </a>
        </div>
    </div>
</x-layouts.app>
