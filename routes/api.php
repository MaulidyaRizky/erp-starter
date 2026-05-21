<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CustomerController;

// ==========================================
// RUTE MODUL UTAMA & PRAKTIKUM AWAL
// ==========================================
Route::get('/customers', [CustomerController::class, 'index']);

Route::get('/transactions', function () {
    return response()->json([
        ["invoice" => "INV001", "customer" => "Andi", "total" => 500000],
        ["invoice" => "INV002", "customer" => "Sinta", "total" => 350000]
    ]);
});

// ==========================================
// PENUGASAN BAGIAN B, C & TUGAS TAMBAHAN (PRODUK)
// Note: Rute teks statis ditaruh DI ATAS rute parameter dinamis {id}
// ==========================================
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/filter-stock', [ProductController::class, 'filterStock']);
Route::get('/products/max-price', [ProductController::class, 'maxPrice']);
Route::get('/products/min-stock', [ProductController::class, 'minStock']);
Route::get('/products/category/{category}', [ProductController::class, 'filterCategory']);

// BAGIAN A: Detail produk berdasarkan ID (Taruh paling bawah dari rumpun produk)
Route::get('/products/{id}', [ProductController::class, 'show']);

// ==========================================
// PENUGASAN CUSTOMER & TRANSAKSI (BAGIAN C & TUGAS TAMBAHAN)
// ==========================================
Route::get('/customers/search', [CustomerController::class, 'searchByCity']);
Route::get('/customers/city/{city}', [CustomerController::class, 'getByCity']);
Route::get('/transactions/summary', [ProductController::class, 'transactionSummary']);

// TUGAS TAMBAHAN 4 — Transaksi Berdasarkan Nama Customer Route Parameter
Route::get('/transactions/customer/{name}', function (string $name) {
    $transactions = [
        ['invoice' => 'INV001', 'customer' => 'Andi', 'total' => 500000],
        ['invoice' => 'INV002', 'customer' => 'Sinta', 'total' => 350000],
        ['invoice' => 'INV003', 'customer' => 'Andi', 'total' => 120000]
    ];
    
    $result = [];
    foreach ($transactions as $trx) {
        if (strtolower($trx['customer']) == strtolower($name)) {
            $result[] = $trx;
        }
    }
    return response()->json($result);
});

// BAGIAN C (Studi Kasus 4) — Multi Parameter Route (/api/report/{year}/{month})
Route::get('/report/{year}/{month}', function (string $year, string $month) {
    return response()->json([
        'message' => "Menampilkan report ERP untuk periode bulan $month tahun $year",
        'tahun' => $year,
        'bulan' => $month,
        'status' => 'Generated successfully'
    ]);
});