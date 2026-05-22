<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class DashboardController extends Controller
{
public function index()
{
$products = [
[
'name' => 'Laptop',
'stock' => 20
],
[
'name' => 'Mouse',
'stock' => 50
]
];
return view('dashboard', compact('products'));
}
}