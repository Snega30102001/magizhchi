<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Address;
use Exception;
use Illuminate\Support\Facades\Log;

class AddressComponent extends Component
{
    public $addresses;
    public $selectAddress;

    public function mount()
    {
        // Fetch addresses for the authenticated user
        $this->addresses = auth()->user()->addresses;
    }

    public function deleteAddress($addressId)
    {
        try {
            // Ensure the user is authenticated
            $user = auth()->user();
            if (!$user) {
                throw new \Exception('User not authenticated');
            }

            // Find and delete the address
            $address = Address::findOrFail($addressId);
            $address->delete();

            // Check if there are any remaining addresses for the user and update the first one
            $existingAddress = Address::where('user_id', $user->id)->first();
            if ($existingAddress) {
                $existingAddress->update(['is_updated' => 1]);
            }

            // Refresh addresses after deletion
            $this->addresses = $user->addresses()->get();
            
            // Dispatch Livewire event to refresh the component
            $this->emit('refreshComponent', 'Address deleted successfully!');
        } catch (\Exception $e) {
            // Handle the exception and possibly notify the user
            $this->emit('refreshComponent', 'Failed to delete the address: ' . $e->getMessage());
        }
    }

    public function selectAddress($id)
    {
        $selectedAddress = Address::where('id', $id)->first();
        $selectedAddress->is_updated = 1;
        $selectedAddress->save();
        Address::where('user_id', auth()->user()->id)
            ->where('id', '<>', $id)
            ->update(['is_updated' => 0]);
    }

    public function render()
    {
        try{
            $address = Address::where('user_id','=',auth()->user()->id)->get();
            return view('livewire.address-component',compact('address'));
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }
}
