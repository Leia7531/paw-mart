<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with('cartItems.product')->where('user_id', Auth::id())->first();
        return view('posts.cart', ['cart' => $cart]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Check if the requested quantity is available
        if ($product->quantity < $request->quantity) {
            return response()->json(['message' => 'Not enough stock available.'], 400);
        }

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $item = $cart->cartItems()->where('product_id', $request->product_id)->first();

        if ($item) {
            // Check if the total quantity exceeds the stock
            if ($product->quantity < ($item->quantity + $request->quantity)) {
                return response()->json(['message' => 'Not enough stock available to increase quantity.'], 400);
            }

            $item->quantity += $request->quantity;
            $item->save();
            return response()->json(['message' => 'Product already in cart, quantity increased!'], 200);
        } 
        else {
            $cart->cartItems()->create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'unit_price' => $product->price,
            ]);
        }

        return response()->json(['message' => 'Product added to cart successfully!'], 200);
    }

    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', Auth::id())->first();
        $item = $cart?->cartItems()->where('id', $itemId)->first();

        if ($item) {
            $product = $item->product;

            // Check if the updated quantity exceeds the stock
            if ($product->quantity < $request->quantity) {
                return redirect()->back()->with('error', 'Not enough stock available.');
            }

            $item->update(['quantity' => $request->quantity]);
            return redirect()->back()->with('success', 'Cart updated successfully.');
        }

        return redirect()->back()->with('error', 'Item not found in your cart.');
    }

    public function destroy($itemId)
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        $item = $cart?->cartItems()->where('id', $itemId)->first();

        if ($item) {
            $item->delete();
            return redirect()->back()->with('success', 'Item removed from cart.');
        }

        return redirect()->back()->with('error', 'Item not found in your cart.');
    }
}
