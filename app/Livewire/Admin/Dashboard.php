<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $totalOrders = Order::count();
        $totalRevenue = Order::whereIn('status', ['completed'])->sum('total');
        $pendingOrders = Order::where('status', 'pending')->count();
        $preparingOrders = Order::where('status', 'preparing')->count();
        $readyOrders = Order::where('status', 'ready')->count();
        $completedOrders = Order::where('status', 'completed')->count();

        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::whereDate('created_at', today())
            ->whereIn('status', ['completed'])
            ->sum('total');

        $recentOrders = Order::with('items.meal', 'user')
            ->latest()
            ->take(10)
            ->get();

        $lowStockMeals = Meal::with('category')
            ->where('stock', '<=', 5)
            ->where('stock', '>', 0)
            ->get();

        $outOfStockMeals = Meal::with('category')
            ->where('stock', 0)
            ->get();

        $topSellingMeals = Meal::withCount(['orderItems as total_quantity' => function($query) {
            $query->select(\DB::raw('SUM(quantity)'));
        }])
        ->having('total_quantity', '>', 0)
        ->orderBy('total_quantity', 'desc')
        ->take(5)
        ->get();

        return view('livewire.admin.dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'preparingOrders',
            'readyOrders',
            'completedOrders',
            'todayOrders',
            'todayRevenue',
            'recentOrders',
            'lowStockMeals',
            'outOfStockMeals',
            'topSellingMeals'
        ));
    }
}
