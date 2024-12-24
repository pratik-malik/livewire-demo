<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;

class HomeController extends Controller
{
    public function productIndex() {
        $productCount = Product::count();
        return view('dashboard.products-page', compact('productCount'));
    }

    public function userIndex() {
        $productCount = User::count();
        return view('dashboard.users-page');
    }
}
