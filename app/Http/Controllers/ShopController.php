<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Species;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $species = Species::all();

        $query = Product::query();

        // Filter by categories
        if ($request->has('categories') && !empty($request->categories)) {
            $categoryIds = explode(',', $request->categories);
            $query->whereIn('category_id', $categoryIds);
        }

        // Filter by species
        if ($request->has('species') && !empty($request->species)) {
            $speciesIds = explode(',', $request->species);
            $query->whereIn('species_id', $speciesIds);
        }

        // Search by name
        if ($request->has('search') && $request->search !== '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(6);

        // Return partial view for AJAX requests
        if ($request->ajax()) {
            return view('posts.components.product-grid', compact('products'))->render();
        }

        return view('posts.shop', compact('categories', 'species', 'products'));
    }
}
