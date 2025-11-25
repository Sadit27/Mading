@extends('layout.main')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12 mb-4">
            <h2>Hasil Pencarian</h2>
            @if(request('q'))
            <p class="text-muted">Menampilkan hasil untuk: "<strong>{{ request('q') }}</strong>"</p>
            @endif
            <p class="text-muted">{{ $artikels->total() }} artikel ditemukan</p>
        </div>
    </div>

    <!-- Search Form -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('search') }}">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="q" 
                                       placeholder="Cari artikel..." value="{{ request('q') }}">
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="kategori">
                                    <option value="">Semua Kategori</option>
                                    @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Results -->
    <div class="row">
        @forelse($artikels as $artikel)
        <div class="col-md-6 mb-4">
            <div class="card artikel-card h-100 shadow-sm">
                <div class="row g-0">
                    <div class="col-4">
                        @if($artikel->foto)
                        <img src="{{ asset('storage/' . $artikel->foto) }}" class="img-fluid rounded-start h-100" 
                             style="object-fit: cover;" alt="{{ $artikel->judul }}">
                        @else
                        <div class="bg-light h-100 d-flex align-items-center justify-content-center rounded-start">
                            <i class="fas fa-image fa-2x text-muted"></i>
                        </div>
                        @endif
                    </div>
                    <div class="col-8">
                        <div class="card-body p-3">
                            <span class="badge bg-primary mb-1">{{ $artikel->kategori->nama_kategori }}</span>
                            <h6 class="card-title">
                                <a href="{{ route('artikel.show.public', $artikel) }}" class="text-decoration-none">
                                    {{ $artikel->judul }}
                                </a>
                            </h6>
                            <p class="card-text small">{{ Str::limit(strip_tags($artikel->isi), 80) }}</p>
                            <small class="text-muted">
                                <i class="fas fa-user"></i> {{ $artikel->user->name }} • 
                                <i class="fas fa-heart text-danger"></i> {{ $artikel->likesCount() }} • 
                                <i class="fas fa-calendar"></i> {{ $artikel->created_at->format('d/m/Y') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-search fa-4x text-muted mb-3"></i>
            <h4>Tidak Ada Hasil</h4>
            <p class="text-muted">Coba gunakan kata kunci yang berbeda atau pilih kategori lain.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">
                <i class="fas fa-home"></i> Kembali ke Home
            </a>
        </div>
        @endforelse
    </div>

    @if($artikels->hasPages())
    <div class="row">
        <div class="col-12">
            {{ $artikels->appends(request()->query())->links() }}
        </div>
    </div>
    @endif
</div>
@endsection