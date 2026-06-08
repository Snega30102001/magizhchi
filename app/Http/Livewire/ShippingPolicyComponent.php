<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Exception;
use Illuminate\Support\Facades\Log;

class ShippingPolicyComponent extends Component
{
    public function render()
    {
        try{
            return view('livewire.shipping-policy-component');
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }
}
