<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function productIndex() {
        $productCount = Product::count();
        return view('dashboard.products-page', compact('productCount'));
    }

    public function productEdit($id) {
        return view('dashboard.product-edit', compact('id'));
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
