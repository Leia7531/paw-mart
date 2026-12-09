<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Species;

class SpeciesController extends Controller
{
    public function index()
    {
        $species = Species::all();
        return view('species.index', compact('species'));
    }
    // // @foreach( $species as $species)
// <a href="{{ route('species.show', $species->id) }}">
// <button> {{$species->name}}</button>
// </a>
// // @endforeach

    public function show($id)
    {
        $species = Species::findOrFail($id);
        $products = Product::where('species_id', $id)->get();
        return view('species.show', compact('species', 'products'));
    }
    
}
    // public function create()
    // {
    //     return view('species.create');
    // }

    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255|unique:species,name',
    //         'category_id' => 'required|exists:categories,id',
    //     ]);

    //     Species::create($validated);

    //     return redirect()->route('species.index')->with('success', 'Species created successfully.');
    // }   
// }
