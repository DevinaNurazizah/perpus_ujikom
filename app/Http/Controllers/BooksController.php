<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BooksController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('admin.books', compact('books'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('admin.tambah_buku', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required|integer',
            'stok' => 'required|integer',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time().'_'.str_replace(' ', '_', $file->getClientOriginalName());
            // Store file in public/books
            $file->move(public_path('books'), $filename);
            $data['gambar'] = $filename;
        }

        Book::create($data);

        return redirect()->route('data_buku.index')
                         ->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit(Book $data_buku)
    {
        $categories = \App\Models\Category::all();
        return view('admin.edit_buku', ['book' => $data_buku, 'categories' => $categories]);
    }

    public function update(Request $request, Book $data_buku)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required|integer',
            'stok' => 'required|integer',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($data_buku->gambar && file_exists(public_path('books/' . $data_buku->gambar))) {
                unlink(public_path('books/' . $data_buku->gambar));
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            $file->move(public_path('books'), $filename);
            $data['gambar'] = $filename;
        }

        $data_buku->update($data);

        return redirect()->route('data_buku.index')
                         ->with('success', 'Data buku berhasil diupdate');
    }

    public function destroy(Book $data_buku)
    {
        // Hapus file gambar
        if ($data_buku->gambar && file_exists(public_path('books/' . $data_buku->gambar))) {
            unlink(public_path('books/' . $data_buku->gambar));
        }

        $data_buku->delete();

        return redirect()->route('data_buku.index')
                         ->with('success', 'Data buku berhasil dihapus');
    }
}
