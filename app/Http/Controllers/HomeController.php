<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\Like;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class HomeController extends Controller
{
    public function index()
    {
        $artikelTerbaru = Artikel::with(['user', 'kategori'])
            ->where('status', 'publish')
            ->latest()
            ->take(6)
            ->get();

        $kategoris = Kategori::withCount('artikels')->get();
        
        $totalArtikel = Artikel::where('status', 'publish')->count();
        $totalKategori = Kategori::count();
        $totalPenulis = User::whereHas('artikels', function($query) {
            $query->where('status', 'publish');
        })->count();
        $totalLikes = Like::count();

        return view('pages.home', compact(
            'artikelTerbaru',
            'kategoris',
            'totalArtikel',
            'totalKategori', 
            'totalPenulis',
            'totalLikes'
        ));
    }

    public function showArtikel(Artikel $artikel)
    {
        if ($artikel->status !== 'publish') {
            abort(404);
        }

        $artikelTerkait = Artikel::where('kategori_id', $artikel->kategori_id)
            ->where('id', '!=', $artikel->id)
            ->where('status', 'publish')
            ->latest()
            ->take(5)
            ->get();

        $kategoris = Kategori::withCount(['artikels' => function($query) {
            $query->where('status', 'publish');
        }])->get();

        $artikelPopuler = Artikel::withCount('likes')
            ->where('status', 'publish')
            ->orderBy('likes_count', 'desc')
            ->take(5)
            ->get();

        return view('pages.artikel.show', compact('artikel', 'artikelTerkait', 'kategoris', 'artikelPopuler'));
    }

    public function showKategori(Kategori $kategori)
    {
        $artikels = Artikel::with(['user', 'kategori'])
            ->where('kategori_id', $kategori->id)
            ->where('status', 'publish')
            ->latest()
            ->paginate(10);

        $kategoriLain = Kategori::withCount(['artikels' => function($query) {
            $query->where('status', 'publish');
        }])->get();

        $artikelTerbaru = Artikel::with(['user', 'kategori'])
            ->where('status', 'publish')
            ->latest()
            ->take(5)
            ->get();

        return view('pages.artikel.kategori', compact('kategori', 'artikels', 'kategoriLain', 'artikelTerbaru'));
    }

    public function allArtikel(Request $request)
    {
        $kategori = $request->get('kategori');
        
        $artikels = Artikel::with(['user', 'kategori'])
            ->where('status', 'publish')
            ->when($kategori, function($q) use ($kategori) {
                $q->where('kategori_id', $kategori);
            })
            ->latest()
            ->paginate(12);
        
        $kategoris = Kategori::withCount(['artikels' => function($query) {
            $query->where('status', 'publish');
        }])->get();
        
        return view('pages.artikel.index', compact('artikels', 'kategoris', 'kategori'));
    }

    public function allKategori()
    {
        $kategoris = Kategori::withCount(['artikels' => function($query) {
            $query->where('status', 'publish');
        }])->get();
        
        return view('pages.kategori.index', compact('kategoris'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $kategori = $request->get('kategori');
        
        $artikels = Artikel::with(['user', 'kategori'])
            ->where('status', 'publish')
            ->when($query, function($q) use ($query) {
                $q->where('judul', 'like', '%' . $query . '%')
                  ->orWhere('isi', 'like', '%' . $query . '%');
            })
            ->when($kategori, function($q) use ($kategori) {
                $q->where('kategori_id', $kategori);
            })
            ->latest()
            ->paginate(12);
        
        $kategoris = Kategori::withCount(['artikels' => function($query) {
            $query->where('status', 'publish');
        }])->get();
        
        return view('pages.search', compact('artikels', 'kategoris', 'query', 'kategori'));
    }

    public function downloadArtikelPdf(Artikel $artikel)
    {
        if ($artikel->status !== 'publish') {
            abort(404);
        }
        
        $pdf = Pdf::loadView('pdf.artikel', compact('artikel'));
        return $pdf->download(str_replace(' ', '_', $artikel->judul) . '.pdf');
    }
}