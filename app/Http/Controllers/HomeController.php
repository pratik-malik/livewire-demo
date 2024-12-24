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
        return view('dashboard.users-page');
    }

    public function rolesIndex() {
        return view('dashboard.roles-page');
    }

    public function permissionsIndex() {
        return view('dashboard.permissions-page');
    }
}
