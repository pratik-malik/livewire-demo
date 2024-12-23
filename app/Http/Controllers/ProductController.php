<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $productCount = Product::count();
        return view('products-page', compact('productCount'));
    }
}
