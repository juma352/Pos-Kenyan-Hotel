<?php

use App\Livewire\Actions\Logout;

$logout = function (Logout $logout) {
    $logout();

    $this->redirect('/', navigate: true);
};

?>

<div class="flex flex-col h-full">
    <!-- Logo -->
    <div class="shrink-0 flex items-center justify-center h-16 bg-white border-b">
        <a href="{{ route('dashboard') }}" wire:navigate>
            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
        </a>
    </div>

    @auth
    <!-- Navigation Links -->
    <nav class="flex-grow bg-white border-r">
        <div class="space-y-1">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                {{ __('Dashboard') }}
            </x-nav-link>

            @if(auth()->user()->role === 'admin')
                <x-nav-link :href="route('admin.categories')" :active="request()->routeIs('admin.categories')" wire:navigate>
                    {{ __('Categories') }}
                </x-nav-link>
                <x-nav-link :href="route('admin.meals')" :active="request()->routeIs('admin.meals')" wire:navigate>
                    {{ __('Meals') }}
                </x-nav-link>
            @elseif(auth()->user()->role === 'cashier')
                <x-nav-link :href="route('cashier')" :active="request()->routeIs('cashier')" wire:navigate>
                    {{ __('Order Screen') }}
                </x-nav-link>
            @elseif(auth()->user()->role === 'kitchen')
                <x-nav-link :href="route('kitchen')" :active="request()->routeIs('kitchen')" wire:navigate>
                    {{ __('Queue') }}
                </x-nav-link>
            @endif
        </div>
    </nav>

    <!-- User Dropdown -->
    <div class="bg-white border-t">
        <div class="px-4 py-3">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-10 w-10 rounded-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 20.993V24H0v-2.993A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <div class="font-medium text-base text-gray-800">{{ auth()->user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile')" wire:navigate>
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <button wire:click="logout" class="w-full text-start">
                    <x-responsive-nav-link>
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </button>
            </div>
        </div>
    </div>
    @endauth
</div>