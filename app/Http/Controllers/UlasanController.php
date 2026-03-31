<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Models\User;
use App\Models\Book;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasans = Ulasan::with(['user', 'buku'])->get();
        return view('admin.data_ulasan', compact('ulasans'));
    }

    public function create()
    {
        $users = User::where('role', 'user')->get();
        $books = Book::all();
        return view('admin.tambah_ulasan', compact('users', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:books,id',
            'ulasan' => 'required',
            'rating' => 'required|integer|between:1,5',
        ]);

        Ulasan::create([
            'user_id' => $request->user_id,
            'buku_id' => $request->buku_id,
            'ulasan' => $request->ulasan,
            'rating' => $request->rating,
        ]);

        return redirect('/data_ulasan')->with('success', 'Ulasan berhasil ditambahkan');
    }

    public function edit(Ulasan $ulasan)
    {
        $users = User::where('role', 'user')->get();
        $books = Book::all();
        return view('admin.edit_ulasan', [
            'data_ulasan' => $ulasan,
            'users' => $users,
            'books' => $books
        ]);
    }

    public function update(Request $request, Ulasan $ulasan)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:books,id',
            'ulasan' => 'required',
            'rating' => 'required|integer|between:1,5',
        ]);

        $ulasan->update([
            'user_id' => $request->user_id,
            'buku_id' => $request->buku_id,
            'ulasan' => $request->ulasan,
            'rating' => $request->rating,
        ]);

        return redirect('/data_ulasan')->with('success', 'Ulasan berhasil diupdate');
    }

    public function destroy(Ulasan $ulasan)
    {
        $ulasan->delete();
        return redirect('/data_ulasan')->with('success', 'Ulasan berhasil dihapus');
    }
}
