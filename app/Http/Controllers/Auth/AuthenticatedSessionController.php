<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;
use App\Models\Cart;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Process cart items
        $user = Auth::user();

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

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        try {
            // Attempt to log out the user
            Auth::guard('web')->logout();
    
            // Retrieve recently viewed products from session
            $recentlyViewedProducts = $request->session()->get('recently_viewed_products', []);
    
            // Invalidate the session and regenerate token
            $request->session()->invalidate();
            $request->session()->regenerateToken();
    
            // Re-store recently viewed products in session
            $request->session()->put('recently_viewed_products', $recentlyViewedProducts);
    
            // Redirect to the home page
            return redirect('/');
        } catch (\Exception $e) {
            // Log the exception
            \Log::error('Logout failed: ' . $e->getMessage());
    
            // Optionally, you can set an error message in the session and redirect
            $request->session()->flash('error', 'An error occurred while logging out. Please try again.');
    
            // Redirect back to the previous page or home page
            return redirect()->back();
        }
    }
    
}
