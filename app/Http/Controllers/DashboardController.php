<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        // Data yang akan dilempar dan ditampilkan ke halaman HTML
        $products = [
            ['name' => 'Laptop', 'stock' => 20],
            ['name' => 'Mouse', 'stock' => 50]
        ];
        
        return view('dashboard', compact('products'));
    }
}