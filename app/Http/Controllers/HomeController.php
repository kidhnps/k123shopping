<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('status', true)->latest()->paginate(12);
        return view('welcome', compact('products'));
    }
}
