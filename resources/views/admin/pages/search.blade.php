@extends('admin.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ empty($query) ? 'Semua Artikel' : 'Hasil Pencarian' }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">{{ empty($query) ? 'Semua Artikel' : 'Pencarian: "' . $query . '"' }}</li>
    </ol>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-{{ empty($query) ? 'newspaper' : 'search' }} me-1"></i>
            @if(empty($query))
                Menampilkan semua artikel ({{ $artikels->total() }} artikel)
            @else
                Ditemukan {{ $artikels->total() }} artikel untuk "{{ $query }}"
            @endif
        </div>
        <div class="card-body">
            @if($artikels->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                @if(auth()->user()->isAdmin() || auth()->user()->isGuru())
                                <th>Penulis</th>
                                @endif
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($artikels as $artikel)
                            <tr>
                                <td>{{ Str::limit($artikel->judul, 60) }}</td>
                                @if(auth()->user()->isAdmin() || auth()->user()->isGuru())
                                <td>{{ $artikel->user->name }}</td>
                                @endif
                                <td>{{ $artikel->kategori->nama_kategori }}</td>
                                <td>
                                    <span class="badge bg-{{ $artikel->status == 'publish' ? 'success' : 'warning' }}">
                                        {{ ucfirst($artikel->status) }}
                                    </span>
                                </td>
                                <td>{{ $artikel->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('artikel.show', $artikel->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if(auth()->user()->isAdmin() || auth()->id() == $artikel->user_id)
                                    <a href="{{ route('artikel.edit', $artikel->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $artikels->appends(['q' => $query])->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    @if(empty($query))
                        <p class="text-muted">Belum ada artikel tersedia</p>
                    @else
                        <p class="text-muted">Tidak ada artikel yang ditemukan untuk "{{ $query }}"</p>
                    @endif
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
