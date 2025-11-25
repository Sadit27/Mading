@extends('admin.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 mb-4">Laporan Aktivitas E-Mading</h1>

    <!-- Statistik -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-newspaper fa-2x mb-2"></i>
                    <h3>{{ $totalArtikel }}</h3>
                    <p>Total Artikel</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h3>{{ $artikelPublish }}</h3>
                    <p>Artikel Published</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="fas fa-edit fa-2x mb-2"></i>
                    <h3>{{ $artikelDraft }}</h3>
                    <p>Artikel Draft</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Form -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-download me-1"></i>
            Export Laporan
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.export.pdf') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Bulan</label>
                    <input type="month" class="form-control" name="bulan" value="{{ now()->format('Y-m') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <select class="form-select" name="kategori">
                        <option value="">Semua Kategori</option>
                        @foreach($artikelPerKategori as $kat)
                        <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Tables -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-line me-1"></i>
                    Artikel per Bulan (6 Bulan Terakhir)
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Bulan</th>
                                    <th>Jumlah Artikel</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($artikelPerBulan as $data)
                                <tr>
                                    <td>{{ $data['bulan'] }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $data['jumlah'] }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-tags me-1"></i>
                    Artikel per Kategori
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th>Jumlah Artikel</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($artikelPerKategori as $kategori)
                                <tr>
                                    <td>{{ $kategori->nama_kategori }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $kategori->artikels_count }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Penulis Terpopuler -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-users me-1"></i>
                    Penulis Terpopuler
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Ranking</th>
                                    <th>Nama Penulis</th>
                                    <th>Role</th>
                                    <th>Artikel Published</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($penulisPopuler as $penulis)
                                <tr>
                                    <td>
                                        @if($loop->iteration == 1)
                                            <i class="fas fa-trophy text-warning"></i> #{{ $loop->iteration }}
                                        @elseif($loop->iteration == 2)
                                            <i class="fas fa-medal text-secondary"></i> #{{ $loop->iteration }}
                                        @elseif($loop->iteration == 3)
                                            <i class="fas fa-award text-warning"></i> #{{ $loop->iteration }}
                                        @else
                                            #{{ $loop->iteration }}
                                        @endif
                                    </td>
                                    <td>{{ $penulis->name }}</td>
                                    <td>
                                        @if($penulis->role == 'admin')
                                            <span class="badge bg-danger">Admin</span>
                                        @elseif($penulis->role == 'guru')
                                            <span class="badge bg-warning">Guru</span>
                                        @else
                                            <span class="badge bg-info">Siswa</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ $penulis->artikels_count }} artikel</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection