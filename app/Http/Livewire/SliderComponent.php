<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Category;
use App\Models\Product;
use Cart;
use Exception;
use Illuminate\Support\Facades\Log;

class SliderComponent extends Component
{
    public $slug;
    public $quantity = 1;
    public $selectedSize;

    public function mount($slug){
        $this->slug=$slug;
    }

    public function render()
    {
        try{
            $product=Product::where('slug',$this->slug)->first();
            $categories=Category::orderBy('name','ASC')->get();
            $products=Product::latest()->take(8)->get();
    
            return view('livewire.slider-component',['product'=>$product,'products'=>$products,'categories'=>$categories]);
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }
}
