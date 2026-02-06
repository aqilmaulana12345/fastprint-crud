<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f9f9f9;
        }

        h1 {
            color: #333;
        }

        a {
            text-decoration: none;
            margin-bottom: 20px;
            display: inline-block;
        }

        a button {
            padding: 8px 16px;
            background-color: #777;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        a button:hover {
            background-color: #555;
        }

        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
            width: 400px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        button[type="submit"] {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        button[type="submit"]:hover {
            background-color: #45a049;
        }

        ul {
            padding-left: 20px;
        }

        ul li {
            color: red;
        }
    </style>
</head>
<body>
    <h1>Tambah Transaksi</h1>

    <a href="{{ route('transactions.index') }}"><button>Kembali</button></a>

    <!-- Error Validation -->
    @if($errors->any())
        <ul>
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf

        <label>Tipe:</label>
        <select name="type">
            <option value="jual" {{ old('type') == 'jual' ? 'selected' : '' }}>Jual</option>
            <option value="beli" {{ old('type') == 'beli' ? 'selected' : '' }}>Beli</option>
        </select>

        <label>Produk:</label>
        <input type="text" name="product" value="{{ old('product') }}">

        <label>Harga:</label>
        <input type="number" name="price" step="0.01" value="{{ old('price') }}">

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
