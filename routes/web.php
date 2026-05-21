<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// GANTI BAGIAN DASHBOARD INI:
Route::get('/dashboard', function () {
    // Data Produk (yang sudah ada sebelumnya)
    $products = [
        ['name' => 'Laptop', 'stock' => 20],
        ['name' => 'Mouse', 'stock' => 50]
    ];
    
    // Latihan Mandiri Tugas 2: Tambahkan data transaksi baru di sini
    $transactions = [
        ['invoice' => 'INV001', 'customer' => 'Andi', 'total' => 500000]
    ];
    
    // Gabungkan dan kirim kedua data ($products dan $transactions) menggunakan compact()
    return view('dashboard', compact('products', 'transactions'));
});