<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Auth;

class MyAccountComponent extends Component
{
    public function render()
    {
        if(Auth::check()){
            return view('livewire.my-account-component');
        }else{
            return view('livewire.login-intimation-component');
        }
    }
}
