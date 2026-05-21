<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ERP Starter Dashboard</title>
</head>
<body>
    <h1>ERP Starter Dashboard</h1>
    <p>Selamat datang di sistem ERP sederhana.</p>
    <hr>

    <h2>Daftar Produk</h2>
    <ul>
        @foreach($products as $product)
            <li>{{ $product['name'] }} - Stock: {{ $product['stock'] }}</li>
        @endforeach
    </ul>

    <hr>

    <h2>Daftar Transaksi ERP</h2>
    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 50%;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>Invoice</th>
                <th>Customer</th>
                <th>Total Belanja</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
                <tr>
                    <td>{{ $transaction['invoice'] }}</td>
                    <td>{{ $transaction['customer'] }}</td>
                    <td>Rp {{ number_format($transaction['total'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>