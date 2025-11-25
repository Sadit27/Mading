<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $totalArtikel = Artikel::count();
        $artikelPublish = Artikel::where('status', 'publish')->count();
        $artikelDraft = Artikel::where('status', 'draft')->count();
        
        // Artikel per bulan (6 bulan terakhir)
        $artikelPerBulan = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = Artikel::whereYear('created_at', $date->year)
                           ->whereMonth('created_at', $date->month)
                           ->count();
            $artikelPerBulan[] = [
                'bulan' => $date->format('M Y'),
                'jumlah' => $count
            ];
        }
        
        // Artikel per kategori
        $artikelPerKategori = Kategori::withCount('artikels')->get();
        
        // Penulis terpopuler
        $penulisPopuler = User::withCount(['artikels' => function($query) {
            $query->where('status', 'publish');
        }])->orderBy('artikels_count', 'desc')->take(5)->get();

        return view('admin.pages.laporan.index', compact(
            'totalArtikel', 'artikelPublish', 'artikelDraft',
            'artikelPerBulan', 'artikelPerKategori', 'penulisPopuler'
        ));
    }

    public function exportPdf(Request $request)
    {
        $bulan = $request->bulan ?? now()->format('Y-m');
        $kategori = $request->kategori;
        
        $artikels = Artikel::with(['user', 'kategori'])
            ->when($bulan, function($query) use ($bulan) {
                $query->whereYear('created_at', substr($bulan, 0, 4))
                      ->whereMonth('created_at', substr($bulan, 5, 2));
            })
            ->when($kategori, function($query) use ($kategori) {
                $query->where('kategori_id', $kategori);
            })
            ->where('status', 'publish')
            ->latest()
            ->get();

        $pdf = Pdf::loadView('admin.pages.laporan.pdf', compact('artikels', 'bulan', 'kategori'));
        
        $filename = 'laporan-artikel-' . $bulan . '.pdf';
        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $bulan = $request->bulan ?? now()->format('Y-m');
        $kategori = $request->kategori;
        
        $artikels = Artikel::with(['user', 'kategori'])
            ->when($bulan, function($query) use ($bulan) {
                $query->whereYear('created_at', substr($bulan, 0, 4))
                      ->whereMonth('created_at', substr($bulan, 5, 2));
            })
            ->when($kategori, function($query) use ($kategori) {
                $query->where('kategori_id', $kategori);
            })
            ->where('status', 'publish')
            ->latest()
            ->get();

        // Simple CSV response for now (bisa diganti dengan Excel library)
        $filename = 'laporan-artikel-' . $bulan . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($artikels) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Judul', 'Penulis', 'Kategori', 'Status', 'Tanggal']);
            
            foreach ($artikels as $index => $artikel) {
                fputcsv($file, [
                    $index + 1,
                    $artikel->judul,
                    $artikel->user->name,
                    $artikel->kategori->nama_kategori,
                    ucfirst($artikel->status),
                    $artikel->created_at->format('d/m/Y H:i')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}