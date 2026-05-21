<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Data array statis utama sesuai modul penugasan
    private $products = [
        [
            'id' => 1,
            'name' => 'Laptop',
            'price' => 12000000,
            'stock' => 10
        ],
        [
            'id' => 2,
            'name' => 'Mouse',
            'price' => 150000,
            'stock' => 40
        ],
        [
            'id' => 3,
            'name' => 'Keyboard',
            'price' => 350000,
            'stock' => 15
        ]
    ];

    // BAGIAN A — Tampilkan Product Berdasarkan ID (/api/products/{id})
    public function show(string $id)
    {
        foreach ($this->products as $product) {
            if ($product['id'] == $id) {
                return response()->json($product);
            }
        }
        return response()->json(['message' => 'Product not found'], 404);
    }

    // BAGIAN B — Cari Product Berdasarkan Nama (/api/products/search?name=mouse)
    public function search(Request $request)
    {
        $searchName = $request->query('name');
        $result = [];

        foreach ($this->products as $product) {
            if (str_contains(strtolower($product['name']), strtolower($searchName))) {
                $result[] = $product;
            }
        }
        return response()->json($result);
    }

    // BAGIAN C (Studi Kasus 1) — Filter Product Berdasarkan Stock Lebih Besar Dari Query
    public function filterStock(Request $request)
    {
        $minStock = $request->query('stock', 0);
        $result = [];

        foreach ($this->products as $product) {
            if ($product['stock'] > $minStock) {
                $result[] = $product;
            }
        }
        return response()->json($result);
    }

    // BAGIAN C (Studi Kasus 3) — Transaction Summary
    public function transactionSummary()
    {
        $transactions = [
            ['invoice' => 'INV001', 'customer' => 'Andi', 'total' => 500000],
            ['invoice' => 'INV002', 'customer' => 'Sinta', 'total' => 350000],
            ['invoice' => 'INV003', 'customer' => 'Budi', 'total' => 650000],
        ];

        $totalTransaksi = count($transactions);
        $totalNominal = 0;

        foreach ($transactions as $trx) {
            $totalNominal += $trx['total'];
        }

        $rataRata = $totalTransaksi > 0 ? $totalNominal / $totalTransaksi : 0;

        return response()->json([
            'total_transaksi' => $totalTransaksi,
            'total_nominal_transaksi' => $totalNominal,
            'rata_rata_transaksi' => $rataRata
        ]);
    }

    // BAGIAN C (Studi Kasus 5) — Kombinasi Parameter Kategori dan Query Min Price
    public function filterCategory(Request $request, string $category)
    {
        // Simulasi kategori karena data awal modul tidak ada field kategori
        $simulatedProducts = [
            ['id' => 1, 'name' => 'Laptop', 'price' => 12000000, 'stock' => 10, 'category' => 'electronic'],
            ['id' => 2, 'name' => 'Mouse', 'price' => 150000, 'stock' => 40, 'category' => 'accessories'],
            ['id' => 3, 'name' => 'Keyboard', 'price' => 350000, 'stock' => 15, 'category' => 'accessories']
        ];

        $minPrice = $request->query('min_price', 0);
        $result = [];

        foreach ($simulatedProducts as $product) {
            if (strtolower($product['category']) == strtolower($category) && $product['price'] >= $minPrice) {
                $result[] = $product;
            }
        }
        return response()->json($result);
    }

    // TUGAS TAMBAHAN 1 — Menampilkan Product dengan Harga Paling Mahal
    public function maxPrice()
    {
        $maxProduct = null;
        foreach ($this->products as $product) {
            if ($maxProduct === null || $product['price'] > $maxProduct['price']) {
                $maxProduct = $product;
            }
        }
        return response()->json($maxProduct);
    }

    // TUGAS TAMBAHAN 2 — Menampilkan Product dengan Stock Paling Sedikit
    public function minStock()
    {
        $minProduct = null;
        foreach ($this->products as $product) {
            if ($minProduct === null || $product['stock'] < $minProduct['stock']) {
                $minProduct = $product;
            }
        }
        return response()->json($minProduct);
    }
}