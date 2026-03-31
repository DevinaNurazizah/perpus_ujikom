<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        // List data untuk tabel laporan
        $dataBuku = Book::all();
        $dataPeminjaman = Peminjaman::with(['user', 'buku'])
            ->whereIn('status', ['menunggu', 'dipinjam', 'ditolak'])
            ->orderBy('created_at', 'desc')
            ->get();
        $dataPengembalian = Peminjaman::with(['user', 'buku'])
            ->where('status', 'dikembalikan')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.laporan', compact(
            'dataBuku',
            'dataPeminjaman',
            'dataPengembalian'
        ));
    }

    public function cetak(Request $request)
    {
        $type = $request->query('type', 'all');
        $dataBuku = Book::all();
        $dataPeminjaman = Peminjaman::with(['user', 'buku'])
            ->whereIn('status', ['menunggu', 'dipinjam', 'ditolak'])
            ->orderBy('created_at', 'desc')
            ->get();
        $dataPengembalian = Peminjaman::with(['user', 'buku'])
            ->where('status', 'dikembalikan')
            ->orderBy('updated_at', 'desc')
            ->get();
        
        return view('admin.cetak_laporan', compact('dataBuku', 'dataPeminjaman', 'dataPengembalian', 'type'));
    }
}
