<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Cart;
use Exception;
use Illuminate\Support\Facades\Log;

class WishlistIconComponent extends Component
{
    protected $listeners = ['refreshComponent' => '$refresh'];

    public function render()
    {
        try{
            return view('livewire.wishlist-icon-component');
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }
}
