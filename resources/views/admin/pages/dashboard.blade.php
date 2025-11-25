@extends('admin.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard E-Mading</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard {{ ucfirst(auth()->user()->role) }}</li>
    </ol>
    
    @if(auth()->user()->isAdmin())
        {{-- Admin Dashboard --}}
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="h5">{{ $totalArtikel }}</div>
                                <div>Total Artikel</div>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-newspaper fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('artikel.index') }}">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="h5">{{ $artikelDraft }}</div>
                                <div>Draft Artikel</div>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-edit fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('artikel.index') }}?status=draft">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="h5">{{ $artikelPublish }}</div>
                                <div>Artikel Published</div>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('artikel.index') }}?status=publish">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="card bg-info text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="h5">{{ $totalUsers }}</div>
                                <div>Total Users</div>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('users.index') }}">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
        @if($artikelPending > 0)
        <div class="alert alert-warning d-flex align-items-center" role="alert">
            <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
            <div class="flex-grow-1">
                <h5 class="alert-heading mb-1">Artikel Perlu Verifikasi!</h5>
                <p class="mb-0">Ada <strong>{{ $artikelPending }}</strong> artikel yang menunggu verifikasi Anda.</p>
            </div>
            <a href="{{ route('artikel.verifikasi') }}" class="btn btn-warning">
                <i class="fas fa-clipboard-check me-1"></i>Verifikasi Sekarang
            </a>
        </div>
        @endif
        
        <div class="row">
        
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-newspaper me-1"></i>
                Artikel Terbaru (Semua)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 40%">Judul</th>
                                <th style="width: 20%">Penulis</th>
                                <th style="width: 15%">Kategori</th>
                                <th style="width: 10%">Status</th>
                                <th style="width: 15%">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($artikelTerbaru as $artikel)
                            <tr>
                                <td>{{ Str::limit($artikel->judul, 60) }}</td>
                                <td>{{ $artikel->user->name }}</td>
                                <td>{{ $artikel->kategori->nama_kategori }}</td>
                                <td>
                                    <span class="badge bg-{{ $artikel->status == 'publish' ? 'success' : 'warning' }}">
                                        {{ ucfirst($artikel->status) }}
                                    </span>
                                </td>
                                <td>{{ $artikel->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif(auth()->user()->isGuru())
        {{-- Guru Dashboard --}}
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="h5">{{ $totalArtikel }}</div>
                                <div>Total Artikel</div>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-newspaper fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('artikel.index') }}">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="h5">{{ $artikelDraft }}</div>
                                <div>Draft Artikel</div>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-edit fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('artikel.index') }}?status=draft">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="h5">{{ $artikelPublish }}</div>
                                <div>Artikel Published</div>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('artikel.index') }}?status=publish">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="card bg-info text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="h5">{{ $artikelSaya }}</div>
                                <div>Artikel Saya</div>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-user-edit fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('artikel.index') }}?author={{ auth()->id() }}">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
        @if($artikelPending > 0)
        <div class="alert alert-warning d-flex align-items-center" role="alert">
            <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
            <div class="flex-grow-1">
                <h5 class="alert-heading mb-1">Artikel Perlu Verifikasi!</h5>
                <p class="mb-0">Ada <strong>{{ $artikelPending }}</strong> artikel yang menunggu verifikasi Anda.</p>
            </div>
            <a href="{{ route('artikel.verifikasi') }}" class="btn btn-warning">
                <i class="fas fa-clipboard-check me-1"></i>Verifikasi Sekarang
            </a>
        </div>
        @endif
        
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-newspaper me-1"></i>
                Artikel Terbaru (Untuk Verifikasi)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 40%">Judul</th>
                                <th style="width: 20%">Penulis</th>
                                <th style="width: 15%">Kategori</th>
                                <th style="width: 10%">Status</th>
                                <th style="width: 15%">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($artikelTerbaru as $artikel)
                            <tr>
                                <td>{{ Str::limit($artikel->judul, 60) }}</td>
                                <td>{{ $artikel->user->name }}</td>
                                <td>{{ $artikel->kategori->nama_kategori }}</td>
                                <td>
                                    <span class="badge bg-{{ $artikel->status == 'publish' ? 'success' : 'warning' }}">
                                        {{ ucfirst($artikel->status) }}
                                    </span>
                                </td>
                                <td>{{ $artikel->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    @else
        {{-- Siswa Dashboard --}}
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="h5">{{ $artikelSaya }}</div>
                                <div>Artikel Saya</div>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-newspaper fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('artikel.index') }}">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="h5">{{ $artikelSayaDraft }}</div>
                                <div>Draft Saya</div>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-edit fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('artikel.index') }}?status=draft">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="h5">{{ $artikelSayaPublish }}</div>
                                <div>Artikel Published</div>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('artikel.index') }}?status=publish">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="card bg-info text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="h5">{{ $totalKategori }}</div>
                                <div>Kategori Tersedia</div>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-tags fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('artikel.create') }}">Buat Artikel</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-newspaper me-1"></i>
                Artikel Saya Terbaru
            </div>
            <div class="card-body">
                @if($artikelSayaTerbaru->count() > 0)
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($artikelSayaTerbaru as $artikel)
                            <tr>
                                <td>{{ $artikel->judul }}</td>
                                <td>{{ $artikel->kategori->nama_kategori }}</td>
                                <td>
                                    <span class="badge bg-{{ $artikel->status == 'publish' ? 'success' : 'warning' }}">
                                        {{ ucfirst($artikel->status) }}
                                    </span>
                                </td>
                                <td>{{ $artikel->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('artikel.edit', $artikel->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">Belum ada artikel. <a href="{{ route('artikel.create') }}">Buat artikel pertama Anda!</a></p>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection