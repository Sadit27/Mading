@extends('admin.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 mb-4">
        <i class="fas fa-clipboard-check me-2"></i>Verifikasi Artikel
    </h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <i class="fas fa-exclamation-triangle me-1"></i>
            Artikel Menunggu Verifikasi ({{ $artikels->total() }})
        </div>
        <div class="card-body">
            @if($artikels->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($artikels as $artikel)
                            <tr>
                                <td>{{ $loop->iteration + ($artikels->currentPage() - 1) * $artikels->perPage() }}</td>
                                <td>
                                    @if($artikel->foto)
                                        <img src="{{ asset('storage/' . $artikel->foto) }}" alt="Foto" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $artikel->judul }}</strong>
                                    <br>
                                    <small class="text-muted">{{ Str::limit(strip_tags($artikel->isi), 80) }}</small>
                                </td>
                                <td>
                                    <i class="fas fa-user me-1"></i>{{ $artikel->user->name }}
                                    <br>
                                    <small class="text-muted">{{ ucfirst($artikel->user->role) }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $artikel->kategori->nama_kategori }}</span>
                                </td>
                                <td>
                                    @if($artikel->status == 'pending')
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-clock me-1"></i>Pending
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-file me-1"></i>Draft
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $artikel->created_at->format('d/m/Y') }}<br><small>{{ $artikel->created_at->format('H:i') }}</small></td>
                                <td>
                                    <div class="btn-group-vertical" role="group">
                                        <a href="{{ route('artikel.show', $artikel) }}" class="btn btn-info btn-sm mb-1">
                                            <i class="fas fa-eye me-1"></i>Lihat
                                        </a>
                                        <form method="POST" action="{{ route('artikel.approve', $artikel) }}" class="mb-1">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm w-100" onclick="return confirm('Setujui artikel ini?')">
                                                <i class="fas fa-check me-1"></i>Setujui
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('artikel.reject', $artikel) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm w-100" onclick="return confirm('Tolak artikel ini?')">
                                                <i class="fas fa-times me-1"></i>Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $artikels->links('pagination::bootstrap-5') }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                    <h4>Tidak Ada Artikel yang Perlu Diverifikasi</h4>
                    <p class="text-muted">Semua artikel sudah diproses!</p>
                    <a href="{{ route('artikel.index') }}" class="btn btn-primary">
                        <i class="fas fa-newspaper me-1"></i>Lihat Semua Artikel
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
