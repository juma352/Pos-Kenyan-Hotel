<x-layouts.app>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">Cashier Dashboard</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('cashier') }}" class="bg-white p-4 rounded-lg shadow-md hover:bg-gray-100">
                <h3 class="text-lg font-semibold">Go to Order Screen</h3>
                <p class="text-gray-600">Create and manage customer orders.</p>
            </a>
        </div>
    </div>
</x-layouts.app>
