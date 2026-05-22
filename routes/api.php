<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;

Route::get('/products', function () {
    return [
        [
            'id' => 1,
            'name' => 'Laptop',
            'price' => 12000000
        ],
        [
            'id' => 2,
            'name' => 'Mouse',
            'price' => 150000
        ]
    ];
});

Route::get('/customers', function () {
return response()->json([
[
'id' => 1,
'name' => 'Andi',
'city' => 'Denpasar'
],
[
'id' => 2,
'name' => 'Budi',
'city' => 'Jakarta'
]
]);
});

Route::get('/transactions', function () {
    return response()->json([
        [
            "invoice" => "INV001",
            "customer" => "Andi",
            "total" => 500000
        ]
    ]);
});

Route::get('/products/filter-stock', function (Request $request) {
    $products = [
        ["name" => "Laptop", "price" => 12000000, "stock" => 10],
        ["name" => "Mouse", "price" => 150000, "stock" => 50],
        ["name" => "Keyboard", "price" => 350000, "stock" => 25],
        ["name" => "Monitor", "price" => 3000000, "stock" => 8],
    ];

    $minStock = $request->query('stock', 0);

    $filtered = array_filter($products, function ($product) use ($minStock) {
        return $product['stock'] > $minStock;
    });

    return response()->json(array_values($filtered));
});

Route::get('/customers/city/{city}', function ($city) {
    $customers = [
        ["name" => "Andi", "email" => "andi@email.com", "city" => "denpasar"],
        ["name" => "Budi", "email" => "budi@email.com", "city" => "jakarta"],
        ["name" => "Sari", "email" => "sari@email.com", "city" => "denpasar"],
        ["name" => "Dewi", "email" => "dewi@email.com", "city" => "surabaya"],
    ];

    $filtered = array_filter($customers, function ($customer) use ($city) {
        return strtolower($customer['city']) === strtolower($city);
    });

    return response()->json(array_values($filtered));
});

Route::get('/transactions/summary', function () {
    $transactions = [
        ["invoice" => "INV001", "customer" => "Andi", "total" => 500000],
        ["invoice" => "INV002", "customer" => "Budi", "total" => 1500000],
        ["invoice" => "INV003", "customer" => "Sari", "total" => 750000],
    ];

    $totalTransaksi = count($transactions);
    $totalNominal = array_sum(array_column($transactions, 'total'));
    $rataRata = $totalNominal / $totalTransaksi;

    return response()->json([
        "total_transaksi" => $totalTransaksi,
        "total_nominal"   => $totalNominal,
        "rata_rata"       => $rataRata,
    ]);
});

Route::get('/report/{year}/{month}', function ($year, $month) {
    $transactions = [
        ["invoice" => "INV001", "customer" => "Andi", "total" => 500000,  "year" => 2025, "month" => 10],
        ["invoice" => "INV002", "customer" => "Budi", "total" => 1500000, "year" => 2025, "month" => 10],
        ["invoice" => "INV003", "customer" => "Sari", "total" => 750000,  "year" => 2025, "month" => 9],
        ["invoice" => "INV004", "customer" => "Dewi", "total" => 300000,  "year" => 2024, "month" => 10],
    ];

    $filtered = array_filter($transactions, function ($trx) use ($year, $month) {
        return $trx['year'] == $year && $trx['month'] == $month;
    });

    return response()->json([
        "year"         => (int) $year,
        "month"        => (int) $month,
        "transactions" => array_values($filtered),
    ]);
});

Route::get('/products/category/{category}', function (Request $request, $category) {
    $products = [
        ["name" => "Laptop",       "category" => "electronic", "price" => 12000000],
        ["name" => "Mouse",        "category" => "electronic", "price" => 150000],
        ["name" => "Keyboard",     "category" => "electronic", "price" => 350000],
        ["name" => "Meja Kerja",   "category" => "furniture",  "price" => 800000],
        ["name" => "Kursi Kantor", "category" => "furniture",  "price" => 1200000],
        ["name" => "Buku Laravel", "category" => "book",       "price" => 85000],
    ];

    $minPrice = $request->query('min_price', 0);

    $filtered = array_filter($products, function ($product) use ($category, $minPrice) {
        return strtolower($product['category']) === strtolower($category)
            && $product['price'] >= $minPrice;
    });

    return response()->json(array_values($filtered));
});

Route::get('/products/max-price', function () {
    $products = [
        ["name" => "Laptop",       "price" => 12000000, "stock" => 10],
        ["name" => "Mouse",        "price" => 150000,   "stock" => 50],
        ["name" => "Keyboard",     "price" => 350000,   "stock" => 25],
        ["name" => "Monitor",      "price" => 3000000,  "stock" => 8],
    ];

    $maxPrice = max(array_column($products, 'price'));
    $product = array_filter($products, fn($p) => $p['price'] === $maxPrice);

    return response()->json(array_values($product)[0]);
});

Route::get('/products/min-stock', function () {
    $products = [
        ["name" => "Laptop",       "price" => 12000000, "stock" => 10],
        ["name" => "Mouse",        "price" => 150000,   "stock" => 50],
        ["name" => "Keyboard",     "price" => 350000,   "stock" => 25],
        ["name" => "Monitor",      "price" => 3000000,  "stock" => 8],
    ];

    $minStock = min(array_column($products, 'stock'));
    $product = array_filter($products, fn($p) => $p['stock'] === $minStock);

    return response()->json(array_values($product)[0]);
});

Route::get('/customers/search', function (Request $request) {
    $customers = [
        ["name" => "Andi", "email" => "andi@email.com", "city" => "denpasar"],
        ["name" => "Budi", "email" => "budi@email.com", "city" => "jakarta"],
        ["name" => "Sari", "email" => "sari@email.com", "city" => "denpasar"],
        ["name" => "Dewi", "email" => "dewi@email.com", "city" => "jakarta"],
    ];

    $city = $request->query('city', '');

    $filtered = array_filter($customers, fn($c) => 
        strtolower($c['city']) === strtolower($city)
    );

    return response()->json(array_values($filtered));
});

Route::get('/transactions/customer/{name}', function ($name) {
    $transactions = [
        ["invoice" => "INV001", "customer" => "Andi", "total" => 500000],
        ["invoice" => "INV002", "customer" => "Budi", "total" => 1500000],
        ["invoice" => "INV003", "customer" => "Andi", "total" => 750000],
        ["invoice" => "INV004", "customer" => "Sari", "total" => 300000],
    ];

    $filtered = array_filter($transactions, fn($t) => 
        strtolower($t['customer']) === strtolower($name)
    );

    return response()->json(array_values($filtered));
});