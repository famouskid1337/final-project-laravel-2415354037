<!DOCTYPE html>
<html>
<head>
    <title>ERP Dashboard</title>
</head>
<body>
    <h1>ERP Starter Dashboard</h1>

    <h2>Daftar Produk</h2>
    <ul>
        @foreach($products as $product)
        <li>{{ $product['name'] }} - Stock: {{ $product['stock'] }}</li>
        @endforeach
    </ul>

    <h2>Daftar Transaksi</h2>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Customer</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $trx)
            <tr>
                <td>{{ $trx['invoice'] }}</td>
                <td>{{ $trx['customer'] }}</td>
                <td>Rp {{ number_format($trx['total'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>