<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return view('livewire.dashboard.admin');
        }

        if ($user->role === 'cashier') {
            return view('livewire.dashboard.cashier');
        }

        if ($user->role === 'kitchen') {
            return view('livewire.dashboard.kitchen');
        }

        return view('livewire.dashboard.default');
    }
}
