<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Log;
use Livewire\WithPagination;

class OrderHistoryComponent extends Component
{
    use WithPagination;

    public function render()
    {
        try{
            $orders = Order::where('email',auth()->user()->email)->whereIn('id', function ($query) {
                $query->selectRaw('MIN(id)')
                    ->from('orders')
                    ->where('payment_status', 'PAYMENT_SUCCESS')
                    ->groupBy('order_id');
            })->latest()->paginate(30);
            return view('livewire.order-history-component',compact('orders'));
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }
}
