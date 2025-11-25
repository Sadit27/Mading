<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isGuru()) {
            return $this->guruDashboard();
        } else {
            return $this->siswaDashboard();
        }
    }
    
    private function adminDashboard()
    {
        $totalArtikel = Artikel::count();
        $artikelDraft = Artikel::where('status', 'draft')->count();
        $artikelPublish = Artikel::where('status', 'publish')->count();
        $artikelPending = Artikel::whereIn('status', ['pending', 'draft'])->count();
        $totalKategori = Kategori::count();
        $totalUsers = User::count();
        $artikelTerbaru = Artikel::with(['user', 'kategori'])->latest()->take(5)->get();
        
        return view('admin.pages.dashboard', compact(
            'totalArtikel',
            'artikelDraft',
            'artikelPublish',
            'artikelPending',
            'totalKategori',
            'totalUsers',
            'artikelTerbaru'
        ));
    }
    
    private function guruDashboard()
    {
        $totalArtikel = Artikel::count();
        $artikelDraft = Artikel::where('status', 'draft')->count();
        $artikelPublish = Artikel::where('status', 'publish')->count();
        $artikelPending = Artikel::whereIn('status', ['pending', 'draft'])->count();
        $artikelSaya = Artikel::where('user_id', auth()->id())->count();
        $artikelTerbaru = Artikel::with(['user', 'kategori'])->latest()->take(5)->get();
        
        return view('admin.pages.dashboard', compact(
            'totalArtikel',
            'artikelDraft',
            'artikelPublish',
            'artikelPending',
            'artikelSaya',
            'artikelTerbaru'
        ));
    }
    
    private function siswaDashboard()
    {
        $artikelSaya = Artikel::where('user_id', auth()->id())->count();
        $artikelSayaDraft = Artikel::where('user_id', auth()->id())->where('status', 'draft')->count();
        $artikelSayaPublish = Artikel::where('user_id', auth()->id())->where('status', 'publish')->count();
        $totalKategori = Kategori::count();
        $artikelSayaTerbaru = Artikel::where('user_id', auth()->id())->with(['kategori'])->latest()->take(5)->get();
        
        return view('admin.pages.dashboard', compact(
            'artikelSaya',
            'artikelSayaDraft',
            'artikelSayaPublish',
            'totalKategori',
            'artikelSayaTerbaru'
        ));
    }
    
    public function search(Request $request)
    {
        $query = $request->input('q', '');
        $user = auth()->user();
        
        if ($user->isAdmin() || $user->isGuru()) {
            $artikels = Artikel::with(['user', 'kategori'])
                ->when(!empty($query), function($q) use ($query) {
                    $q->where(function($subQ) use ($query) {
                        $subQ->where('judul', 'like', "%{$query}%")
                             ->orWhere('isi', 'like', "%{$query}%");
                    });
                })
                ->latest()
                ->paginate(10);
        } else {
            $artikels = Artikel::where('user_id', auth()->id())
                ->with(['kategori'])
                ->when(!empty($query), function($q) use ($query) {
                    $q->where(function($subQ) use ($query) {
                        $subQ->where('judul', 'like', "%{$query}%")
                             ->orWhere('isi', 'like', "%{$query}%");
                    });
                })
                ->latest()
                ->paginate(10);
        }
        
        return view('admin.pages.search', compact('artikels', 'query'));
    }
}