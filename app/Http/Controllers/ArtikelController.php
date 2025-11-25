<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtikelController extends Controller
{
    public function index()
    {
        $query = Artikel::with(['user', 'kategori']);
        
        // Filter berdasarkan role
        if (auth()->user()->isSiswa()) {
            $query->where('user_id', auth()->id());
        }
        
        $artikels = $query
            ->when(request('status'), function($query) {
                $query->where('status', request('status'));
            })
            ->when(request('search'), function($query) {
                $query->where('judul', 'like', '%' . request('search') . '%');
            })
            ->when(request('author'), function($query) {
                $query->where('user_id', request('author'));
            })
            ->latest()
            ->paginate(10);

        return view('admin.pages.artikel.index', compact('artikels'));
    }

    public function create()
    {
        // Admin tidak bisa membuat artikel
        if (auth()->user()->isAdmin()) {
            abort(403, 'Admin tidak dapat membuat artikel.');
        }
        
        $kategoris = Kategori::all();
        return view('admin.pages.artikel.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        // Admin tidak bisa membuat artikel
        if (auth()->user()->isAdmin()) {
            abort(403, 'Admin tidak dapat membuat artikel.');
        }
        
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'kategori_id' => 'required|exists:kategoris,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        
        // Set status berdasarkan role
        if (auth()->user()->isSiswa()) {
            $data['status'] = 'pending';
        } else {
            $data['status'] = $request->status ?? 'draft';
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('artikel', 'public');
        }

        Artikel::create($data);

        $message = auth()->user()->isSiswa() 
            ? 'Artikel berhasil dibuat dan menunggu moderasi!' 
            : 'Artikel berhasil dibuat!';

        return redirect()->route('artikel.index')->with('success', $message);
    }

    public function show(Artikel $artikel)
    {
        return view('admin.pages.artikel.show', compact('artikel'));
    }

    public function edit(Artikel $artikel)
    {
        // Siswa hanya bisa edit artikel sendiri dan yang belum publish
        if (auth()->user()->isSiswa()) {
            if ($artikel->user_id !== auth()->id()) {
                abort(403, 'Anda tidak memiliki akses untuk mengedit artikel ini.');
            }
            if ($artikel->status === 'publish') {
                abort(403, 'Artikel yang sudah publish tidak bisa diedit.');
            }
        }
        
        $kategoris = Kategori::all();
        return view('admin.pages.artikel.edit', compact('artikel', 'kategoris'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        // Siswa hanya bisa update artikel sendiri dan yang belum publish
        if (auth()->user()->isSiswa()) {
            if ($artikel->user_id !== auth()->id()) {
                abort(403, 'Anda tidak memiliki akses untuk mengedit artikel ini.');
            }
            if ($artikel->status === 'publish') {
                abort(403, 'Artikel yang sudah publish tidak bisa diedit.');
            }
        }
        
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'kategori_id' => 'required|exists:kategoris,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        
        // Siswa tidak bisa ubah status
        if (auth()->user()->isSiswa()) {
            unset($data['status']);
            // Jika artikel di-edit siswa, kembalikan ke pending
            if ($artikel->status === 'rejected') {
                $data['status'] = 'pending';
            }
        }

        if ($request->hasFile('foto')) {
            if ($artikel->foto) {
                Storage::disk('public')->delete($artikel->foto);
            }
            $data['foto'] = $request->file('foto')->store('artikel', 'public');
        }

        $artikel->update($data);

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil diupdate!');
    }

    public function destroy(Artikel $artikel)
    {
        // Siswa hanya bisa hapus artikel sendiri yang belum publish
        if (auth()->user()->isSiswa()) {
            if ($artikel->user_id !== auth()->id()) {
                abort(403, 'Anda tidak memiliki akses untuk menghapus artikel ini.');
            }
            if ($artikel->status === 'publish') {
                abort(403, 'Artikel yang sudah publish tidak bisa dihapus.');
            }
        }
        
        if ($artikel->foto) {
            Storage::disk('public')->delete($artikel->foto);
        }
        
        $artikel->delete();

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil dihapus!');
    }

    public function approve(Artikel $artikel)
    {
        // Hanya admin dan guru yang bisa approve
        if (auth()->user()->isSiswa()) {
            abort(403, 'Anda tidak memiliki akses untuk menyetujui artikel.');
        }
        
        $artikel->update(['status' => 'publish']);
        
        // Buat notifikasi untuk penulis (kecuali yang approve sendiri)
        if ($artikel->user_id !== auth()->id()) {
            Notification::create([
                'user_id' => $artikel->user_id,
                'artikel_id' => $artikel->id,
                'type' => 'approved',
                'message' => 'Artikel "' . $artikel->judul . '" telah disetujui dan dipublikasikan!'
            ]);
        }
        
        return back()->with('success', 'Artikel berhasil disetujui dan dipublish!');
    }

    public function reject(Artikel $artikel)
    {
        // Hanya admin dan guru yang bisa reject
        if (auth()->user()->isSiswa()) {
            abort(403, 'Anda tidak memiliki akses untuk menolak artikel.');
        }
        
        $artikel->update(['status' => 'rejected']);
        
        // Buat notifikasi untuk penulis (kecuali yang reject sendiri)
        if ($artikel->user_id !== auth()->id()) {
            Notification::create([
                'user_id' => $artikel->user_id,
                'artikel_id' => $artikel->id,
                'type' => 'rejected',
                'message' => 'Artikel "' . $artikel->judul . '" ditolak. Silakan perbaiki dan kirim ulang.'
            ]);
        }
        
        return back()->with('success', 'Artikel berhasil ditolak!');
    }

    public function updateStatus(Request $request, Artikel $artikel)
    {
        // Hanya admin dan guru yang bisa update status
        if (auth()->user()->isSiswa()) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah status artikel.');
        }
        
        $artikel->update(['status' => $request->status]);
        return back()->with('success', 'Status artikel berhasil diupdate!');
    }

    public function verifikasi()
    {
        // Hanya admin dan guru yang bisa akses
        if (auth()->user()->isSiswa()) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
        
        $artikels = Artikel::with(['user', 'kategori'])
            ->whereIn('status', ['pending', 'draft'])
            ->latest()
            ->paginate(10);
        
        return view('admin.pages.artikel.verifikasi', compact('artikels'));
    }
}