<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    private $customers = [
        ['id' => 1, 'name' => 'Andi', 'city' => 'Denpasar'],
        ['id' => 2, 'name' => 'Sinta', 'city' => 'Bandung'],
        ['id' => 3, 'name' => 'Budi', 'city' => 'Jakarta'],
        ['id' => 4, 'name' => 'Randi', 'city' => 'Denpasar']
    ];

    public function index()
    {
        return response()->json($this->customers);
    }

    // BAGIAN C (Studi Kasus 2) — Customer Berdasarkan Kota Route Parameter (/city/{city})
    public function getByCity(string $city)
    {
        $result = [];
        foreach ($this->customers as $customer) {
            if (strtolower($customer['city']) == strtolower($city)) {
                $result[] = $customer;
            }
        }
        return response()->json($result);
    }

    // TUGAS TAMBAHAN 3 — Mencari Customer Berdasarkan Kota Query Parameter (/search?city=jakarta)
    public function searchByCity(Request $request)
    {
        $cityQuery = $request->query('city');
        $result = [];

        foreach ($this->customers as $customer) {
            if (strtolower($customer['city']) == strtolower($cityQuery)) {
                $result[] = $customer;
            }
        }
        return response()->json($result);
    }
}