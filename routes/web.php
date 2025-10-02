<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\CategoryManager;
use App\Livewire\Admin\MealManager;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Cashier\OrderScreen;
use App\Livewire\Kitchen\Queue;
use App\Livewire\Dashboard as GeneralDashboard;
use App\Livewire\OrderHistory;

Route::view('/', 'welcome');

Route::get('/login', function () {
    return redirect()->route('login');
})->name('login');
Route::get('/register', function () {
    return redirect()->route('register');
})->name('register');

Route::get('/dashboard', GeneralDashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/categories', CategoryManager::class)->name('admin.categories');
    Route::get('/admin/dashboard', Dashboard::class)->name('admin.dashboard');
    Route::get('/admin/meals', MealManager::class)->name('admin.meals');
});

Route::get('/cashier', OrderScreen::class)->middleware(['auth', 'role:cashier'])->name('cashier');
Route::get('/kitchen', Queue::class)->middleware(['auth', 'role:kitchen'])->name('kitchen');

Route::get('/orders/history', OrderHistory::class)->middleware(['auth'])->name('orders.history');