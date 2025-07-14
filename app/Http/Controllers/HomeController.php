<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function productIndex()
    {
        $productCount = Product::count();
        return view('dashboard.products-page', compact('productCount'));
    }

    public function productEdit($id)
    {
        return view('dashboard.product-edit', compact('id'));
    }

    public function userIndex()
    {
        return view('dashboard.users-page');
    }

    public function rolesIndex()
    {
        return view('dashboard.roles-page');
    }

    public function permissionsIndex()
    {
        return view('dashboard.permissions-page');
    }

    public function createOrder(Request $request)
    {
        try {
            $request->validate([
                'payment_intent_id' => 'required|string',
                'amount' => 'required|numeric',
            ]);

            Order::create([
                'user_id' => Auth::id(),
                'payment_intent_id' => $request->payment_intent_id,
                'amount' => $request->amount,
                'status' => 'placed',
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Order created successfully',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Order creation failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
