<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Species;


class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $species = Species::all();

        $query = Product::query();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('species_id')) {
            $query->where('species_id', $request->species_id);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->with('category', 'species')->paginate(10);

        return view('shop.index', compact('products', 'categories', 'species'));
    }

    public function show($id)
    {
        $product = Product::with('category', 'species')->findOrFail($id);

        // Fetch related products (same category or species)
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->orWhere('species_id', $product->species_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('posts.product-details', compact('product', 'relatedProducts'));
    }
    // public function adminIndex()
    // {
    //     $products = Product::with('category', 'species')->paginate(10);
    //     return view('admin.products.index', compact('products'));
    // }

    // public function create()
    // {
    //     $categories = Category::all();
    //     $species = Species::all();
    //     return view('admin.products.create', compact('categories', 'species'));
    // }

    // public function store(Request $request)
    // {
    //     $validatedData = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'description' => 'required|string',
    //         'price' => 'required|numeric',
    //         'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    //         'quantity' => 'required|integer',
    //         'category_id' => 'required|exists:categories,id',
    //         'species_id' => 'required|exists:species,id',
    //     ]);

    //     Product::create($validatedData);

    //     return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    // }
    // public function edit($id)
    // {
    //     $product = Product::findOrFail($id);
    //     $categories = Category::all();
    //     $species = Species::all();
    //     return view('admin.products.edit', compact('product', 'categories', 'species'));
    // }

    // public function update(Request $request, $id)
    // {
    //     $validatedData = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'description' => 'required|string',
    //         'price' => 'required|numeric',
    //         'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    //         'quantity' => 'required|integer',
    //         'category_id' => 'required|exists:categories,id',
    //         'species_id' => 'required|exists:species,id',
    //     ]);

    //     $product = Product::findOrFail($id);
    //     $product->update($validatedData);

    //     return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    // }
    // public function destroy($id)
    // {
    //     $product = Product::findOrFail($id);
    //     $product->delete();

    //     return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    // }

}
