<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class LandingPageController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::latest()->take(8)->get();

        return view('landing', compact('categories', 'products'));
    }
}
