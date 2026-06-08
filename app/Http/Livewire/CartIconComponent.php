<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Cart;
use Exception;
use Illuminate\Support\Facades\Log;

class CartIconComponent extends Component
{
    protected $listeners = ['refreshComponent' => '$refresh'];

    public function render()
    {
        return view('livewire.cart-icon-component');
    }
}
