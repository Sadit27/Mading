@extends('admin.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 mb-4">
        @if(auth()->user()->isAdmin())
            Manajemen Artikel
        @elseif(auth()->user()->isGuru())
            Moderasi Artikel
        @else
            Artikel Saya
        @endif
    </h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-newspaper me-1"></i>
                    Daftar Artikel
                </div>
                @if(!auth()->user()->isAdmin())
                    <a href="{{ route('artikel.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Artikel
                    </a>
                @endif
            </div>
        </div>
        <div class="card-body">
            <!-- Filter -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <form method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" placeholder="Cari artikel..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-3">
                    <select class="form-select" onchange="window.location.href='?status='+this.value">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="publish" {{ request('status') == 'publish' ? 'selected' : '' }}>Published</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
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
                        @forelse($artikels as $artikel)
                        <tr>
                            <td>{{ $loop->iteration + ($artikels->currentPage() - 1) * $artikels->perPage() }}</td>
                            <td>
                                @if($artikel->foto)
                                    <img src="{{ asset('storage/' . $artikel->foto) }}" alt="Foto" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $artikel->judul }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit(strip_tags($artikel->isi), 50) }}</small>
                            </td>
                            <td>{{ $artikel->user->name }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $artikel->kategori->nama_kategori }}</span>
                            </td>
                            <td>
                                @if($artikel->status == 'publish')
                                    <span class="badge bg-success">Published</span>
                                @elseif($artikel->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($artikel->status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>
                            <td>{{ $artikel->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('artikel.show', $artikel) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if(auth()->user()->isAdmin() || auth()->user()->isGuru() || (auth()->user()->isSiswa() && $artikel->user_id == auth()->id()))
                                        <a href="{{ route('artikel.edit', $artikel) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif
                                    
                                    @if(auth()->user()->isAdmin() || auth()->user()->isGuru())
                                        @if($artikel->status === 'pending')
                                            {{-- Tombol Approve/Reject untuk artikel pending --}}
                                            <form method="POST" action="{{ route('artikel.approve', $artikel) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('artikel.reject', $artikel) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm" title="Reject">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @else
                                            {{-- Dropdown status untuk artikel non-pending --}}
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                                    Status
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <form method="POST" action="{{ route('artikel.updateStatus', $artikel) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="draft">
                                                            <button type="submit" class="dropdown-item">Draft</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form method="POST" action="{{ route('artikel.updateStatus', $artikel) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="publish">
                                                            <button type="submit" class="dropdown-item">Publish</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form method="POST" action="{{ route('artikel.updateStatus', $artikel) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="rejected">
                                                            <button type="submit" class="dropdown-item">Reject</button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        @endif
                                    @endif
                                    
                                    @if(auth()->user()->isAdmin() || (auth()->user()->isSiswa() && $artikel->user_id == auth()->id()))
                                        <form method="POST" action="{{ route('artikel.destroy', $artikel) }}" class="d-inline" onsubmit="return confirm('Yakin hapus artikel ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada artikel</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $artikels->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection