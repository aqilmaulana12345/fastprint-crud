<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

// Tambahkan ini di bawah namespace
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::all();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:jual,beli',
            'product' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        Transaction::create($request->only('type', 'product', 'price')); // lebih aman
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'type' => 'required|in:jual,beli',
            'product' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $transaction->update($request->only('type', 'product', 'price'));
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diupdate.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }


    public function show(Transaction $transaction)
{
    return view('transactions.show', compact('transaction'));
}

    // ==============================
    // Integrasi API FastPrint
    // ==============================
    public function fetchFromApi()
    {
        $username = 'tesprogrammer060226C05'; // contoh username
        $date = Carbon::now();
        $password = 'bisacoding-' . $date->format('d') . '-' . $date->format('m') . '-' . $date->format('y');
    
        $url = 'https://recruitment.fastprint.co.id/tes/api_tes_programmer';
    
        try {
            $response = Http::withBasicAuth($username, $password)->get($url);
    
            if ($response->successful() && !empty($response->json())) {
                $data = $response->json();
    
                // Simpan ke database (optional)
                foreach ($data as $item) {
                    Transaction::updateOrCreate(
                        ['product' => $item['product'] ?? 'Unknown'],
                        [
                            'type' => $item['type'] ?? 'jual',
                            'price' => $item['price'] ?? 0,
                        ]
                    );
                }
    
                return redirect()->route('transactions.index')
                    ->with('success', 'Data API berhasil diambil dan disimpan.');
            } else {
                return redirect()->route('transactions.index')
                    ->with('error', 'Gagal mengambil data dari API (data kosong atau API error).');
            }
        } catch (\Exception $e) {
            return redirect()->route('transactions.index')
                ->with('error', 'Gagal menghubungi API: ' . $e->getMessage());
        }
    }
    
    
    
}
