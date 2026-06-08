<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;
use App\Models\Cart;
use Illuminate\Support\Facades\Log;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            // Validate request data
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            // Create the user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Process cart items
            foreach (ShoppingCart::instance('cart')->content() as $cartItem) {
                $existingCartItem = Cart::where('user_id', $user->id)
                    ->where('products_id', $cartItem->model->id)
                    ->where('size', $cartItem->options->size)
                    ->first();

                if ($existingCartItem) {
                    if ($existingCartItem->qty >= $cartItem->model->quantity) {
                        // Update quantity to max available
                        $existingCartItem->qty = $cartItem->model->quantity;
                    } else {
                        // Increment quantity
                        $existingCartItem->qty += $cartItem->qty;
                    }
                    $existingCartItem->save();
                } else {
                    // Create new cart item
                    $cart = new Cart;
                    $cart->user_id = $user->id;  
                    $cart->products_id = $cartItem->model->id;
                    $cart->price = $cartItem->price;
                    $cart->size = $cartItem->options->size;
                    $cart->qty = $cartItem->qty;
                    $cart->save();
                }
            }

            // Trigger the Registered event
            event(new Registered($user));

            // Log the user in
            Auth::login($user);

            // Redirect with success message
            return redirect()->route('my_account')->with('message', 'Registration Successful.');
        } catch (\Exception $e) {
            // Log the exception
            Log::error('Registration failed: ' . $e->getMessage());

            // Optionally, set an error message in the session
            return redirect()->back()->withErrors(['error' => 'Registration failed. Please try again.']);
        }
    }
    
}
