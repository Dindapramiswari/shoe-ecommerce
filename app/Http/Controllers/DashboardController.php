<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductTransaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil semua transaksi user dari tabel ProductTransaction
        $pesanan = ProductTransaction::where('user_id', $user->id)->get();

        // Status pesanan bisa langsung dari kolom 'is_paid'
        $statusPesanan = $pesanan->map(function($trx) {
            return [
                'pesanan' => $trx->shoe->name ?? 'Produk tidak ditemukan',
                'status' => $trx->is_paid ? 'Sudah dibayar' : 'Belum dibayar'
            ];
        });

        return view('dashboard', compact('user', 'pesanan', 'statusPesanan'));
    }
}
