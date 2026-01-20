<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Add a film to the cart.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'film_id' => 'required|exists:films,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Set user_id to a static number (e.g., 1)
        $cart = Cart::create([
            'user_id' => 1, // Static user_id
            'film_id' => $validatedData['film_id'],
            'quantity' => $validatedData['quantity'],
        ]);

        return redirect()->route('cart.index')->with('success', 'Film added to cart.');
    }

    /**
     * Display the cart items.
     */
    public function index()
    {
        $carts = Cart::with('film')->where('user_id', 1)->get(); // Static user_id
        return view('cart.index', compact('carts'));
    }

    /**
     * Remove a film from the cart.
     */
    public function destroy($id)
    {
        $cart = Cart::where('id', $id)->where('user_id', 1)->firstOrFail(); // Static user_id
        $cart->delete();

        return redirect()->route('cart.index')->with('success', 'Film removed from cart.');
    }
}