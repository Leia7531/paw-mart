<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Species;
use Doctrine\DBAL\Query;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }
// // @foreach( $categories as $category)
// <a href="{{ route('categories.show', $category->id) }}">
// <button> {{$categories->name}}</button>
// </a>
// // @endforeach
    public function show($id, Request $request)
    {
        $category = Category::findOrFail($id);
        $products = Product::where('species_id', $id)->get();
        return view('categories.show', compact('category', 'products'));
    }
}

    //     $category = Category::findOrFail($id);
    //     $products = Product::where('category_id', $id)->get();
    //     return view('categories.show', compact('category', 'products'));
    // }
//     public function search(Request $request)
//     {
//         $query = $request->input('query');
//         $categories = Category::where('name', 'LIKE', "%{$query}%")->get();
//         return view('categories.index', compact('categories'));
//     }
//     public function filterBySpecies($speciesId)
//     {
//         $categories = Category::where('species_id', $speciesId)->get();
//         return view('categories.index', compact('categories'));
//     }
//     public function create()
//     {

//         return view('categories.create');
//     }
//     public function store(Request $request)
//     {
//         $validated=$request->validate([
//             'name' => 'required|string|max:255|unique:categories,name',
//             'species_id' => 'required|exists:species,id',
//         ]);

//         Category::create($validated);

//         return redirect()->route('categories.index')->with('success', 'Category created successfully.');
//     }

//     public function edit($id)
//     {
//          $category=Category::findOrFail($id);
//         return view('categories.edit', compact('category'));
//     }

//     public function update(Request $request, $id)
//     {
//         $category=Category::findOrFail($id);
//        $validated=$request->validate([
//             'name' => 'required|string|max:255|unique:categories,name,' .$id,
//             'species_id' => 'required|exists:species,id',
//         ]);

//         $category->update($validated);

//         return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
//     }

//     public function destroy($id)
//     {
//         Category::findOrFail($id)->delete();

//         return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
//     }

// }
