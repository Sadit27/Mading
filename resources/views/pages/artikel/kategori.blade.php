@extends('layout.main')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold">Kategori: {{ $kategori->nama_kategori }}</h2>
                    <p class="text-muted">{{ $artikels->total() }} artikel ditemukan</p>
                </div>
                <a href="{{ route('home') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Home
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            @forelse($artikels as $artikel)
            <div class="card artikel-card mb-4 shadow-sm">
                <div class="row g-0">
                    <div class="col-md-4">
                        @if($artikel->foto)
                        <img src="{{ asset('storage/' . $artikel->foto) }}" class="img-fluid rounded-start h-100" 
                             style="object-fit: cover;" alt="{{ $artikel->judul }}">
                        @else
                        <div class="bg-light h-100 d-flex align-items-center justify-content-center rounded-start">
                            <i class="fas fa-image fa-3x text-muted"></i>
                        </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('artikel.show.public', $artikel) }}" class="text-decoration-none">
                                    {{ $artikel->judul }}
                                </a>
                            </h5>
                            <p class="card-text">{{ Str::limit(strip_tags($artikel->isi), 150) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-user"></i> {{ $artikel->user->name }} • 
                                    <i class="fas fa-calendar"></i> {{ $artikel->created_at->format('d/m/Y') }}
                                </small>
                                <div>
                                    <span class="text-muted me-2">
                                        <i class="fas fa-heart text-danger"></i> {{ $artikel->likesCount() }}
                                    </span>
                                    <a href="{{ route('artikel.show.public', $artikel) }}" class="btn btn-sm btn-outline-primary">
                                        Baca Selengkapnya
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                <h4>Belum Ada Artikel</h4>
                <p class="text-muted">Kategori ini belum memiliki artikel yang dipublikasikan.</p>
            </div>
            @endforelse

            {{ $artikels->links() }}
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Kategori Lain -->
            <div class="card mb-4">
                <div class="card-header">Kategori Lainnya</div>
                <div class="card-body">
                    @foreach($kategoriLain as $kat)
                    <a href="{{ route('kategori.show.public', $kat) }}" 
                       class="badge bg-{{ $kat->id == $kategori->id ? 'primary' : 'secondary' }} text-decoration-none me-1 mb-1">
                        {{ $kat->nama_kategori }} ({{ $kat->artikels_count }})
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Artikel Terbaru -->
            <div class="card">
                <div class="card-header">Artikel Terbaru</div>
                <div class="card-body">
                    @foreach($artikelTerbaru as $terbaru)
                    <div class="d-flex mb-3">
                        @if($terbaru->foto)
                        <img src="{{ asset('storage/' . $terbaru->foto) }}" alt="{{ $terbaru->judul }}" 
                             class="me-3 rounded" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                        <div class="me-3 bg-light rounded d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-image text-muted"></i>
                        </div>
                        @endif
                        <div>
                            <h6 class="mb-1">
                                <a href="{{ route('artikel.show.public', $terbaru) }}" class="text-decoration-none">
                                    {{ Str::limit($terbaru->judul, 50) }}
                                </a>
                            </h6>
                            <small class="text-muted">{{ $terbaru->created_at->format('d/m/Y') }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection