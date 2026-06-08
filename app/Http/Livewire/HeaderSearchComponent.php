<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Exception;
use Illuminate\Support\Facades\Log;

class HeaderSearchComponent extends Component
{
    public $q;

    public function mount(){
        $this->fill(request()->only('q'));
    }
    
    public function render()
    {
        try{
            return view('livewire.header-search-component');
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }
}
