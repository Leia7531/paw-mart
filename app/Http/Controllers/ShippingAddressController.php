<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\ShippingAddress;


class ShippingAddressController extends Controller
{
    public function index()
    {
        $addresses = ShippingAddress::where('user_id', Auth::id())->get();
        return view('shipping.index', compact('addresses'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'street' => 'required|string|max:255',
            'apartment' => 'required|string|max:100',
            'additional_info' => 'nullable|string|max:255',
        ]);
        if($request->has('is_default')) {
            ShippingAddress::where('user_id', Auth::id())->update(['is_default' => false]);
        }
        ShippingAddress::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'city' => $request->city,
            'street' => $request->street,
            'apartment' => $request->apartment,
            'additional_info' => $request->additional_info,
            'is_default' => $request->has('is_default'),
        ]);

        return redirect()->back()->with('success', 'New shipping address saved successfully.');
    }


    public function update(Request $request, $id)
    {
        $address= ShippingAddress::where('id',$id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'street' => 'required|string|max:255',
            'apartment' => 'required|string|max:100',
            'additional_info' => 'nullable|string|max:255',
            'is_default' => 'nullable|boolean',
        ]);

        if($request->has('is_default')) {
            ShippingAddress::where('user_id', Auth::id())->update(['is_default' => false]);

        } 
        $address->update([
            'name' => $request->name,
            'city' => $request->city,
            'street' => $request->street,
            'apartment' => $request->apartment,
            'additional_info' => $request->additional_info,
            'is_default' => $request->has('is_default'),
        ]);

        return redirect()->back()->with('success', 'Shipping address updated successfully.');
    }

    public function destroy($id)
    {
        $address = ShippingAddress::where('id',$id)->where('user_id', Auth::id())->firstOrFail();
        $address->delete();

        return redirect()->back()->with('success', 'Shipping address deleted successfully.');
    }
}
