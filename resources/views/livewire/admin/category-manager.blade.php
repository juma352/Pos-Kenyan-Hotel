<x-layouts.app>
<div class="p-6 space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">Manage Categories</h2>
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800">Back to Dashboard</a>
    </div>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ $editingCategoryId ? 'Edit Category' : 'Add New Category' }}</h3>
        <form wire:submit.prevent="save" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category Name</label>
                <input type="text" wire:model="name" placeholder="Enter category name"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea wire:model="description" placeholder="Enter category description" rows="2"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    {{ $editingCategoryId ? 'Update Category' : 'Add Category' }}
                </button>
                @if($editingCategoryId)
                    <button type="button" wire:click="cancelEdit" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                        Cancel
                    </button>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Categories List</h3>
        <div class="space-y-2">
            @forelse($categories as $category)
                <div class="border border-gray-200 p-4 rounded-lg flex justify-between items-center hover:bg-gray-50 transition">
                    <div>
                        <h4 class="font-semibold text-gray-800">{{ $category->name }}</h4>
                        @if($category->description)
                            <p class="text-sm text-gray-600 mt-1">{{ $category->description }}</p>
                        @endif
                        <p class="text-xs text-gray-500 mt-1">{{ $category->meals()->count() }} meals</p>
                    </div>
                    <div class="flex gap-2">
                        <button wire:click="edit({{ $category->id }})" class="text-blue-600 hover:text-blue-900 font-medium">Edit</button>
                        <button wire:click="delete({{ $category->id }})"
                            onclick="return confirm('Are you sure? This will affect all meals in this category.')"
                            class="text-red-600 hover:text-red-900 font-medium">Delete</button>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">No categories found. Add your first category above.</p>
            @endforelse
        </div>
    </div>
</div>
</x-layouts.app>
