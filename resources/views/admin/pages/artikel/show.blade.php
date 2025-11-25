@extends('admin.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Detail Artikel</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('artikel.index') }}">Artikel</a></li>
        <li class="breadcrumb-item active">Detail</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-eye me-1"></i>
                Detail Artikel
            </div>
            <div>
                <a href="{{ route('artikel.edit', $artikel) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('artikel.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h2 class="mb-3">{{ $artikel->judul }}</h2>
                    
                    @if($artikel->foto)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $artikel->foto) }}" alt="{{ $artikel->judul }}" 
                             class="img-fluid rounded" style="max-height: 400px; width: 100%; object-fit: cover;">
                    </div>
                    @endif
                    
                    <div class="article-content">
                        {!! nl2br(e($artikel->isi)) !!}
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Informasi Artikel</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Penulis:</strong></td>
                                    <td>{{ $artikel->user->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Kategori:</strong></td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $artikel->kategori->nama_kategori }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($artikel->status == 'publish')
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-warning">Draft</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Dibuat:</strong></td>
                                    <td>{{ $artikel->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Diupdate:</strong></td>
                                    <td>{{ $artikel->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Total Likes:</strong></td>
                                    <td>
                                        <i class="fas fa-heart text-danger"></i> {{ $artikel->likesCount() }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if(auth()->user()->isAdmin() || auth()->user()->isGuru())
                    <div class="card mt-3">
                        <div class="card-header">
                            <h6 class="mb-0">Aksi Moderasi</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                @if($artikel->status == 'draft')
                                <form method="POST" action="{{ route('artikel.updateStatus', $artikel) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="publish">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Publish Artikel
                                    </button>
                                </form>
                                @else
                                <form method="POST" action="{{ route('artikel.updateStatus', $artikel) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="draft">
                                    <button type="submit" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Jadikan Draft
                                    </button>
                                </form>
                                @endif
                                
                                <form method="POST" action="{{ route('artikel.destroy', $artikel) }}" 
                                      onsubmit="return confirm('Yakin hapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus Artikel
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection