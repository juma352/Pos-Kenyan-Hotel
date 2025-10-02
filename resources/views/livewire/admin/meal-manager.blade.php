<x-layouts.app>
<div class="p-6">
    <h2 class="text-xl font-bold mb-4">Manage Meals</h2>

    <form wire:submit.prevent="save">
        <input type="text" wire:model="name" placeholder="Meal name" class="input" />
        <input type="number" wire:model="price" placeholder="Price" class="input" />
        <select wire:model="category_id" class="input">
            <option value="">Select Category</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn">Save</button>
    </form>

    <ul class="mt-6">
        @foreach($meals as $meal)
            <li>{{ $meal->name }} - Ksh {{ $meal->price }}</li>
        @endforeach
    </ul>
    @if (session()->has('success'))
    <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

</div>
</x-layouts.app>

