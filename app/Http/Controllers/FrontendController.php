<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FrontendController extends Controller
{
    public function home()
    {
        $categories =  \App\Models\Category::all();
        $species = \App\Models\Species::all();
        return view('posts.welcome', compact('categories', 'species'));
    }

    public function getShop(Request $request)
    {
        $categories = \App\Models\Category::all();
        $species = \App\Models\Species::all();
        $products = \App\Models\Product::paginate(5);

        return view('posts.shop', compact('categories', 'species', 'products'));
    }

    public function sendEmail(Request $request)
    {
        // Validate the form input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Send the email
        Mail::to(env('MAIL_FROM_ADDRESS'))->send(new ContactMail($request->all()));

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}
