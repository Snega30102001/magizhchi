<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Address;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use App\Models\State;
use Exception;
use Illuminate\Support\Facades\Log;

class EditAddressComponent extends Component
{
    public $name;
    public $phoneno;
    public $alt_phoneno;
    public $address;
    public $town;
    public $city;
    public $state;
    public $pincode;
    public $addressId; // Changed from 'id' to 'addressId'

    public function mount($id)
    {
        $this->addressId = $id; // Changed from 'id' to 'addressId'
        $address = Address::findOrFail($id);
        $this->name = $address->name;
        $this->phoneno = $address->phoneno;
        $this->alt_phoneno = $address->alt_phoneno;
        $this->address = $address->address;
        $this->town = $address->town;
        $this->city = $address->city;
        $this->state = $address->state;
        $this->pincode = $address->pincode;
    }

    public function edit()
    {
        $validatedData = $this->validate([
            'name' => 'required|string',
            'phoneno' => 'required|numeric|digits:10',
            'alt_phoneno' => 'nullable|numeric|digits:10',
            'pincode' => 'required|numeric|digits:6',
            'address' => 'required|string',
            'town' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
        ]);

        $address = Address::findOrFail($this->addressId);
        $address->update($validatedData);

        // $this->emit('refreshComponent', 'Address updated successfully!');
        return Redirect::route('address')->with('message', 'Address updated successfully!');
    }

    public function render()
    {
        try{
            $states = State::where('less','!=','0')->get();
            return view('livewire.edit-address-component',compact('states'));
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }
}
