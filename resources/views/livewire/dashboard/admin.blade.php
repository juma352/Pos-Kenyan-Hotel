<x-layouts.app>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">Admin Dashboard</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('admin.categories') }}" class="bg-white p-4 rounded-lg shadow-md hover:bg-gray-100">
                <h3 class="text-lg font-semibold">Manage Categories</h3>
                <p class="text-gray-600">View and add new meal categories.</p>
            </a>
            <a href="{{ route('admin.meals') }}" class="bg-white p-4 rounded-lg shadow-md hover:bg-gray-100">
                <h3 class="text-lg font-semibold">Manage Meals</h3>
                <p class="text-gray-600">View and add new meals.</p>
            </a>
        </div>
    </div>
</x-layouts.app>
