<h1>Detail Transaksi</h1>
<p>Tipe: {{ ucfirst($transaction->type) }}</p>
<p>Produk: {{ $transaction->product }}</p>
<p>Harga: {{ number_format($transaction->price, 2) }}</p>
<a href="{{ route('transactions.index') }}">Kembali</a>
