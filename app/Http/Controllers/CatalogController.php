<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CatalogController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('catalog.index', compact('products'));
    }
}