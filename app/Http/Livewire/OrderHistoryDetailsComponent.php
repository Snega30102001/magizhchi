<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Log;

class OrderHistoryDetailsComponent extends Component
{
    public function mount($id){
        $this->id=$id;
    }
    
    public function render()
    {
        try{
            $order=Order::where('id',$this->id)->first();
            return view('livewire.order-history-details-component',compact('order'));
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }
}
