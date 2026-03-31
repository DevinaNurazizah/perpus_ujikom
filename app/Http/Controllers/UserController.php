<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Peminjaman;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        
        // Buku yang tersedia
        $bukuTersedia = Book::where('stok', '>', 0)->count();
        
        // Peminjaman saya
        $peminjamanSaya = Peminjaman::where('user_id', $user->id)->get();
        $sedangDipinjam = $peminjamanSaya->where('status', 'dipinjam')->count();
        $sudahDikembalikan = $peminjamanSaya->where('status', 'dikembalikan')->count();
        $menungguKonfirmasi = $peminjamanSaya->where('status', 'menunggu')->count();
        
        // Ulasan saya
        $ulasanSaya = Ulasan::where('user_id', $user->id)->count();
        
        // Buku terbaru
        $bukuTerbaru = Book::orderBy('created_at', 'desc')->limit(5)->get();
        
        // Semua buku (katalog) - diurutkan berdasarkan tanggal terbaru (agar buku baru muncul di atas)
        $allBooks = Book::with('kategori')->orderBy('created_at', 'desc')->get();
        
        return view('user.dashboard_new', compact(
            'user',
            'bukuTersedia',
            'sedangDipinjam',
            'sudahDikembalikan',
            'menungguKonfirmasi',
            'ulasanSaya',
            'bukuTerbaru',
            'peminjamanSaya',
            'allBooks'
        ));
    }
    
    public function buku()
    {
        // Ambil kategori yang memiliki buku
        $categories = Category::with(['books' => function($query) {
                $query->orderBy('judul', 'asc');
            }])
            ->get()
            ->filter(function($category) {
                return $category->books->count() > 0;
            })
            ->sortBy(function($category) {
                $order = ['Novel' => 1, 'Nonfiksi' => 2, 'Komik' => 3, 'Autobiografi' => 4];
                return $order[$category->nama] ?? 99;
            });

        // Ambil buku yang tidak punya kategori (jika ada)
        $uncategorizedBooks = Book::whereNull('category_id')->orderBy('judul', 'asc')->get();
        
        if ($uncategorizedBooks->count() > 0) {
            // Kita buat objek dummy kategori untuk menampung buku tanpa kategori
            $noCategory = new Category();
            $noCategory->nama = 'Lainnya';
            $noCategory->setRelation('books', $uncategorizedBooks);
            $categories->push($noCategory);
        }

        return view('user.buku', compact('categories'));
    }

    public function detail($id)
    {
        $book = Book::findOrFail($id);
        $ulasans = Ulasan::where('buku_id', $id)->with('user')->orderBy('created_at', 'desc')->get();
        return view('user.detail_buku', compact('book', 'ulasans'));
    }
    
    public function pinjam(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam'
        ]);
        
        Peminjaman::create([
            'user_id' => auth()->id(),
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'menunggu'
        ]);
        
        return redirect('/user/peminjaman')->with('success', 'Permintaan peminjaman berhasil dikirim! Silakan tunggu konfirmasi admin atau petugas.');
    }
    
    public function peminjaman()
    {
        $user = auth()->user();
        $peminjamans = Peminjaman::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
        return view('user.peminjaman', compact('peminjamans'));
    }

    public function pengembalian()
    {
        $user = auth()->user();
        $pengembalians = Peminjaman::where('user_id', $user->id)
            ->where('status', 'dikembalikan')
            ->orderBy('updated_at', 'desc')
            ->get();
        return view('user.pengembalian', compact('pengembalians'));
    }

    public function cetakBukti($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);

        if ($peminjaman->user_id != auth()->id()) {
            return redirect('/user/peminjaman')->with('error', 'Unauthorized');
        }

        return view('admin.cetak_peminjaman_single', compact('peminjaman'));
    }
    
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->user_id != auth()->id()) {
            return redirect('/user/peminjaman')->with('error', 'Unauthorized');
        }
        
        $peminjaman->update([
            'tanggal_kembali' => now(),
            'status' => 'dikembalikan'
        ]);
        
        // Tambah stok buku
        $buku = Book::find($peminjaman->buku_id);
        $buku->increment('stok');
        
        return redirect('/user/peminjaman')->with('success', 'Buku berhasil dikembalikan!');
    }
    
    public function ulasan(Request $request)
    {
        $request->validate([
            'buku_id' => 'required',
            'ulasan' => 'required',
            'rating' => 'required|integer|min:1|max:5'
        ]);
        
        // Cek apakah sudah pernah ulasan
        $existing = Ulasan::where('user_id', auth()->id())
            ->where('buku_id', $request->buku_id)
            ->first();
            
        if ($existing) {
            $existing->update([
                'ulasan' => $request->ulasan,
                'rating' => $request->rating
            ]);
            return redirect('/user/ulasan')->with('success', 'Ulasan berhasil diubah!');
        }
        
        Ulasan::create([
            'user_id' => auth()->id(),
            'buku_id' => $request->buku_id,
            'ulasan' => $request->ulasan,
            'rating' => $request->rating
        ]);
        
        return redirect('/user/ulasan')->with('success', 'Ulasan berhasil ditambahkan!');
    }
    
    public function semuaUlasan()
    {
        $user = auth()->user();
        $ulasans = Ulasan::where('user_id', $user->id)->with('buku')->orderBy('created_at', 'desc')->get();
        
        // Ambil daftar buku yang sudah pernah dipinjam/dikembalikan oleh user ini untuk pilihan di modal
        $books = Book::whereIn('id', function($query) use ($user) {
            $query->select('buku_id')
                  ->from('peminjamans')
                  ->where('user_id', $user->id);
        })->get();

        return view('user.ulasan', compact('ulasans', 'books'));
    }

    public function cancelPeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->user_id != auth()->id()) {
            return redirect('/user/peminjaman')->with('error', 'Unauthorized');
        }

        if ($peminjaman->status != 'menunggu' && $peminjaman->status != 'ditolak') {
            return redirect('/user/peminjaman')->with('error', 'Hanya permintaan yang menunggu atau ditolak yang bisa dihapus');
        }

        $peminjaman->delete();
        
        return redirect('/user/peminjaman')->with('success', 'Permintaan peminjaman berhasil dihapus');
    }
}
