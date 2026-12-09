<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WishList;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = WishList::with('wishlistItems.product')->where('user_id', Auth::id())->first();

        return view('posts.wishlist', ['wishlist' => $wishlist]);
    }

    public function store(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $wishlist = WishList::firstOrCreate(['user_id' => Auth::id()]);
        $exists = $wishlist->wishlistItems()->where('product_id', $request->product_id)->exists();

        if (!$exists) {
            $wishlist->wishlistItems()->create(['product_id' => $request->product_id]);
            return response()->json(['message' => 'Product added to wishlist successfully!'], 200);
        }

        return response()->json(['message' => 'Product is already in your wish-list.'], 200);
    }

    public function destroy($itemId)
    {
        $wishlist = WishList::where('user_id', Auth::id())->first();
        $item = $wishlist?->wishlistItems()->where('id', $itemId)->first();

        if ($item) {
            $item->delete();
            return redirect()->back()->with('success', 'Item removed from wishlist.');
        }

        return redirect()->back()->with('error', 'Item not found in your wishlist.');
    }
}
