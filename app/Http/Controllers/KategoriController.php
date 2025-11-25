<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('artikels')->paginate(10);
        return view('admin.pages.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        // Hanya admin yang bisa buat kategori
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk membuat kategori.');
        }
        
        return view('admin.pages.kategori.create');
    }

    public function store(Request $request)
    {
        // Hanya admin yang bisa buat kategori
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk membuat kategori.');
        }
        
        $request->validate([
            'nama_kategori' => 'required|max:255|unique:kategoris'
        ]);

        Kategori::create($request->all());

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dibuat!');
    }

    public function edit(Kategori $kategori)
    {
        // Hanya admin yang bisa edit kategori
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit kategori.');
        }
        
        return view('admin.pages.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        // Hanya admin yang bisa update kategori
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit kategori.');
        }
        
        $request->validate([
            'nama_kategori' => 'required|max:255|unique:kategoris,nama_kategori,' . $kategori->id
        ]);

        $kategori->update($request->all());

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(Kategori $kategori)
    {
        // Hanya admin yang bisa hapus kategori
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus kategori.');
        }
        
        if ($kategori->artikels()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih ada artikel!');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}