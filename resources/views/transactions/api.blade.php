<!DOCTYPE html>
<html>
<head>
    <title>Hasil API FastPrint</title>
</head>
<body>
    <h1>Hasil API FastPrint</h1>

    @if(session('success'))
        <div style="color:green">{{ session('success') }}</div>
    @endif

    @if(empty($data))
        <p>Tidak ada data dari API.</p>
    @else
        <table border="1" cellpadding="5">
            <tr>
                <th>Type</th>
                <th>Product</th>
                <th>Price</th>
            </tr>
            @foreach($data as $item)
            <tr>
                <td>{{ $item['type'] ?? 'N/A' }}</td>
                <td>{{ $item['product'] ?? 'N/A' }}</td>
                <td>{{ $item['price'] ?? 0 }}</td>
            </tr>
            @endforeach
        </table>
    @endif

    <a href="{{ route('transactions.index') }}">Kembali ke daftar transaksi</a>
</body>
</html>
