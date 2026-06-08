<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Address;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use App\Models\State;
use Exception;
use Illuminate\Support\Facades\Log;

class AddNewAddressComponent extends Component
{
    public $name;
    public $phoneno;
    public $alt_phoneno;
    public $pincode;
    public $address;
    public $town;
    public $city;
    public $state;

    public function render()
    {
        try{
            $states = State::where('less','!=','0')->get();
            return view('livewire.add-new-address-component',compact('states'));
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }

    public function save()
    {
        // Validate input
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

        // Add user_id to the validated data
        $validatedData['user_id'] = auth()->user()->id;

        // Check if address exists for the user
        $existingAddress = Address::where('user_id', auth()->user()->id)->first();

        if ($existingAddress) {
            Address::create($validatedData);
        } else {
            // Create a new address record
            $validatedData['is_updated'] = 1;
            Address::create($validatedData);
        }

        // Reset form fields after submission
        $this->reset();

        // Dispatch Livewire event to refresh the component
        // $this->emit('refreshComponent', 'Address saved successfully!');

        // Redirect to the 'address' route after saving
        return Redirect::route('address')->with('message', 'Address saved successfully!');
    }

}
