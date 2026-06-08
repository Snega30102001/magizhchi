<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Log;

class ProfileComponent extends Component
{
    public $name;
    public $email;
    public $phoneno;

    public function mount()
    {
        $user = auth()->user();

        if ($user) {
            $this->name = $user->name;
            $this->email = $user->email;
            $this->phoneno = $user->phoneno; // Ensure this matches the attribute name in your database
        }
    }

    public function save()
    {
        $validatedData = $this->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phoneno' => 'required|numeric|digits:10',
        ]);

        $user = auth()->user();
        $user->update($validatedData);

        // Dispatch Livewire event to refresh the component
        $this->emit('refreshComponent', 'Profile info saved successfully!');
    }

    public function render()
    {
        try{
            return view('livewire.profile-component');
        } catch (Exception $e) {
            // Log the exception message
            Log::error('Error fetching products: ' . $e->getMessage());
            // Return an error view component
            return view('livewire.error-page-component');
        }
    }
}
