<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Book;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'buku'])
            ->orderByRaw("FIELD(status, 'menunggu', 'dipinjam', 'dikembalikan', 'ditolak')")
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.data_peminjaman', compact('peminjamans'));
    }

    public function setuju($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Cek stok buku
        $book = Book::find($peminjaman->buku_id);
        if ($book->stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku habis, tidak bisa menyetujui peminjaman.');
        }

        $peminjaman->update([
            'status' => 'dipinjam',
        ]);

        // Kurangi stok buku
        $book->decrement('stok');

        return redirect()->back()->with('success', 'Peminjaman disetujui!');
    }

    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'ditolak']);

        return redirect()->back()->with('success', 'Peminjaman ditolak!');
    }

    public function create()
    {
        $users = User::where('role', 'user')->get();
        $books = Book::where('stok', '>', 0)->get();
        return view('admin.tambah_peminjaman', compact('users', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date',
        ]);

        $peminjaman = Peminjaman::create([
            'user_id' => $request->user_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->tanggal_kembali ? 'dikembalikan' : 'dipinjam',
        ]);

        // Kurangi stok buku
        $book = Book::find($request->buku_id);
        $book->decrement('stok');

        return redirect('/data_peminjaman')->with('success', 'Peminjaman berhasil ditambahkan');
    }

    public function show(Peminjaman $peminjaman)
    {
        return view('admin.data_peminjaman', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $users = User::where('role', 'user')->get();
        $books = Book::all();
        return view('admin.edit_peminjaman', compact('peminjaman', 'users', 'books'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date',
            'status' => 'required|in:dipinjam,dikembalikan',
        ]);

        $oldStatus = $peminjaman->status;
        $newStatus = $request->status;

        $peminjaman->update([
            'user_id' => $request->user_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->status,
        ]);

        // Update stok buku
        if ($oldStatus == 'dipinjam' && $newStatus == 'dikembalikan') {
            $book = Book::find($request->buku_id);
            $book->increment('stok');
        } elseif ($oldStatus == 'dikembalikan' && $newStatus == 'dipinjam') {
            $book = Book::find($request->buku_id);
            $book->decrement('stok');
        }

        return redirect('/data_peminjaman')->with('success', 'Peminjaman berhasil diupdate');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        // Kembalikan stok jika status masih dipinjam
        if ($peminjaman->status == 'dipinjam') {
            $book = Book::find($peminjaman->buku_id);
            $book->increment('stok');
        }

        $peminjaman->delete();
        return redirect('/data_peminjaman')->with('success', 'Peminjaman berhasil dihapus');
    }

    public function pengembalian()
    {
        $pengembalian = Peminjaman::with(['user', 'buku'])
            ->where('status', 'dikembalikan')
            ->get();
        return view('admin.data_pengembalian', compact('pengembalian'));
    }

    public function cetakSingle($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);
        return view('admin.cetak_peminjaman_single', compact('peminjaman'));
    }
}
