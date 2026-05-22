<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class ProductController extends Controller
{
public function index()
{
$products = [
[
'id' => 1,
'name' => 'Laptop',
'stock' => 20,
'price' => 12000000
],
[
'id' => 2,
'name' => 'Keyboard',
'stock' => 15,
'price' => 350000
]
];
return response()->json($products);
}
}