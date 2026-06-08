<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Log;

class TrackingComponent extends Component
{
    public $searchTerm = '';
    public $orders;
    public $orders_tacking;

    public function render()
    {
        try{
            $searchTerm = trim($this->searchTerm);
            if ($searchTerm !== '') {
                $this->orders = Order::where('order_id', '=', $searchTerm)->get();
                $this->orders_tacking = Order::where('order_id', '=', $searchTerm)->take('1')->get();
            } else {
                $this->orders = [];
                $this->orders_tacking = [];
            }
            return view('livewire.tracking-component');
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }
}
