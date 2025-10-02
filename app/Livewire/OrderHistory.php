<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Livewire\WithPagination;

class OrderHistory extends Component
{
    use WithPagination;

    public $statusFilter = '';
    public $searchTable = '';
    public $dateFrom = '';
    public $dateTo = '';

    public function render()
    {
        $query = Order::with('items.meal', 'user');

        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->searchTable) {
            $query->where('table_number', 'like', "%{$this->searchTable}%");
        }

        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        $orders = $query->latest()->paginate(15);

        return view('livewire.order-history', compact('orders'));
    }

    public function clearFilters()
    {
        $this->reset(['statusFilter', 'searchTable', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }
}
