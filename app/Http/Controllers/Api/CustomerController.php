<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
class CustomerController extends Controller
{
public function index()
{
$customers = [
[
'id' => 1,
'name' => 'Andi',
'city' => 'Denpasar'
],
[
'id' => 2,
'name' => 'Sinta',
'city' => 'Bandung'
]
];
return response()->json($customers);
}
}