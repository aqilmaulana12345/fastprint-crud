<!DOCTYPE html>
<html>
<head>
    <title>Daftar Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f9f9f9;
        }

        h1 {
            color: #333;
        }

        a button {
            padding: 8px 16px;
            margin: 5px 0;
            border: none;
            background-color: #4CAF50;
            color: white;
            font-size: 14px;
            cursor: pointer;
            border-radius: 4px;
            transition: 0.3s;
        }

        a button:hover {
            background-color: #45a049;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
        }

        th, td {
            text-align: left;
            padding: 12px;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .success {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 10px;
            margin-top: 10px;
            border-radius: 4px;
        }

        .error {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px;
            margin-top: 10px;
            border-radius: 4px;
        }

        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
            font-size: 13px;
            transition: 0.3s;
        }

        .edit-btn {
            background-color: #2196F3;
        }

        .edit-btn:hover {
            background-color: #1976D2;
        }

        .delete-btn {
            background-color: #f44336;
        }

        .delete-btn:hover {
            background-color: #d32f2f;
        }

        form {
            display: inline;
        }
    </style>
</head>
<body>

    <h1>Daftar Transaksi</h1>

    <!-- Tombol Tambah & Ambil API -->
    <a href="{{ route('transactions.create') }}"><button>Tambah Transaksi</button></a>
    <a href="{{ route('transactions.fetch-api') }}"><button>Ambil Data API</button></a>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <!-- Tabel Transaksi -->
    <table>
        <tr>
            <th>ID</th>
            <th>Tipe</th>
            <th>Produk</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        @forelse($transactions as $t)
        <tr>
    <td>{{ $t->id }}</td>
    <td>{{ ucfirst($t->type) }}</td>
    <td>{{ $t->product }}</td>
    <td>{{ number_format($t->price, 2) }}</td>
    <td>
        <a href="{{ route('transactions.edit', $t->id) }}">
            <button class="action-btn edit-btn">Edit</button>
        </a>
        <form action="{{ route('transactions.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="action-btn delete-btn">Hapus</button>
        </form>
    </td>
</tr>

        @empty
        <tr>
            <td colspan="5" style="text-align:center;">Belum ada transaksi.</td>
        </tr>
        @endforelse
    </table>

</body>
</html>
