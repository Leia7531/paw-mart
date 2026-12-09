<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\ShippingAddress;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cart = Cart::with('cartItems.product')->where('user_id', $user->id)->firstOrFail();
        $addresses = ShippingAddress::where('user_id', $user->id)->get();

        return view('posts.checkout', [
            'cart' => $cart,
            'addresses' => $addresses,
        ]);
    }

    public function placeOrder(Request $request)
    {
        $user = Auth::user();
        $cart = Cart::with('cartItems.product')->where('user_id', $user->id)->firstOrFail();

        // Check if the cart is empty
        if ($cart->cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        // Handle shipping address
        if ($request->has('use_new_address')) {
            // Validate new address fields
            $request->validate([
                'name' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'street' => 'required|string|max:255',
                'apartment' => 'nullable|string|max:255',
                'additional_info' => 'nullable|string|max:500',
            ]);
            $shippingAddress = ShippingAddress::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'city' => $request->city,
                'street' => $request->street,
                'apartment' => $request->apartment,
                'additional_info' => $request->additional_info,
                'is_default' => false,
            ]);
        } else {
            // Validate existing address
            $request->validate([
                'shipping_address_id' => 'required|exists:shipping_addresses,id',
            ]);
            $shippingAddress = ShippingAddress::findOrFail($request->shipping_address_id);
        }

        // Check stock availability
        foreach ($cart->cartItems as $cartItem) {
            if ($cartItem->product->quantity < $cartItem->quantity) {
                return redirect()->back()->with('error', "Not enough stock for product: {$cartItem->product->name}");
            }
        }

        // Calculate totals
        $subtotal = $cart->cartItems->sum(fn($item) => $item->quantity * $item->unit_price);
        $total = $subtotal * 1.1; // Assuming a 10% tax rate

        // Create the order
        $order = Order::create([
            'user_id' => $user->id,
            'shipping_address_id' => $shippingAddress->id,
            'total_price' => $total,
            'status' => 'pending', // Default status
        ]);

        // Create order items and reduce stock
        foreach ($cart->cartItems as $cartItem) {
            // Deduct stock
            $cartItem->product->decrement('quantity', $cartItem->quantity);

            // Create order item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'unit_price' => $cartItem->unit_price,
            ]);
        }

        // Clear the cart
        $cart->cartItems()->delete();

        // Redirect to orders page with success message
        return redirect()->route('ordershistory')->with('success', 'Order placed successfully!');
    }
}
