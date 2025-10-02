<x-layouts.app>
<div class="p-6 space-y-6">
    <h2 class="text-xl font-bold">Manage Categories</h2>

    <form wire:submit.prevent="save" class="flex space-x-2">
        <input type="text" wire:model="name" placeholder="Category name" class="p-2 border rounded w-full">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Add</button>
    </form>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    <ul class="mt-4 space-y-2">
        @foreach($categories as $category)
            <li class="border p-2 rounded">{{ $category->name }}</li>
        @endforeach
    </ul>
</div>
</x-layouts.app>
