<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        return response()->json([
            [
                "invoice" => "INV001",
                "customer" => "Andi",
                "total" => 500000
            ]
        ]);
    }

    public function dashboard()
{
    $products = [
        ["name" => "Laptop", "stock" => 10],
        ["name" => "Mouse", "stock" => 50]
    ];

    $transactions = [
        [
            "invoice" => "INV001",
            "customer" => "Andi",
            "total" => 500000
        ]
    ];

    return view('dashboard', compact('products', 'transactions'));
}
}