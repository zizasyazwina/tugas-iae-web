<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        // Sementara hanya tampilkan teks sederhana
        $cartItems = collect(); // kosong dulu
        $orders = collect();    // kosong dulu

        return view('cart.index', compact('cartItems', 'orders'));
    }
}
