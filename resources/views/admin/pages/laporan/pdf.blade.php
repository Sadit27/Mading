<!DOCTYPE html>
<html>
<head>
    <title>Laporan Artikel E-Mading</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN ARTIKEL E-MADING</h2>
        <p>Periode: {{ $bulan ? date('F Y', strtotime($bulan)) : 'Semua Periode' }}</p>
    </div>

    <div class="info">
        <p><strong>Tanggal Cetak:</strong> {{ now()->format('d F Y H:i') }}</p>
        <p><strong>Total Artikel:</strong> {{ $artikels->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Judul Artikel</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($artikels as $artikel)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $artikel->judul }}</td>
                <td>{{ $artikel->user->name }}</td>
                <td>{{ $artikel->kategori->nama_kategori }}</td>
                <td>{{ ucfirst($artikel->status) }}</td>
                <td>{{ $artikel->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data artikel</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Dicetak oleh: {{ auth()->user()->name }}</p>
        <p>{{ now()->format('d F Y') }}</p>
    </div>
</body>
</html>