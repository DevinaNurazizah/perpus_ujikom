<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.data_kategori', compact('categories'));
    }

    public function create()
    {
        return view('admin.tambah_kategori');
    }

    public function store(Request $request)
    {
        Category::create([
            'nama' => $request->nama
        ]);

        return redirect('/data_kategori')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(Category $kategori)
    {
        return view('admin.edit_kategori', compact('kategori'));
    }

    public function update(Request $request, Category $kategori)
    {
        $kategori->update([
            'nama' => $request->nama
        ]);

        return redirect('/data_kategori')->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy(Category $kategori)
    {
        $kategori->delete();
        return redirect('/data_kategori')->with('success', 'Kategori berhasil dihapus');
    }
}
