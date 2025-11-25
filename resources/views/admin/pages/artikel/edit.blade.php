@extends('admin.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Artikel</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('artikel.index') }}">Artikel</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Form Edit Artikel
        </div>
        <div class="card-body">
            @if($artikel->status === 'rejected' && auth()->user()->isSiswa())
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Artikel Ditolak:</strong> Silakan perbaiki artikel Anda dan kirim ulang untuk moderasi.
                </div>
            @endif
            
            <form method="POST" action="{{ route('artikel.update', $artikel) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Artikel</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                                   id="judul" name="judul" value="{{ old('judul', $artikel->judul) }}" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="isi" class="form-label">Isi Artikel</label>
                            <textarea class="form-control @error('isi') is-invalid @enderror" 
                                      id="isi" name="isi" rows="10" required>{{ old('isi', $artikel->isi) }}</textarea>
                            @error('isi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="kategori_id" class="form-label">Kategori</label>
                            <select class="form-select @error('kategori_id') is-invalid @enderror" 
                                    id="kategori_id" name="kategori_id" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" 
                                        {{ old('kategori_id', $artikel->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Artikel</label>
                            @if($artikel->foto)
                                <div class="mb-2" id="current-photo">
                                    <img src="{{ asset('storage/' . $artikel->foto) }}" alt="Current Photo" 
                                         class="img-thumbnail" style="max-width: 200px;">
                                    <div class="form-text">Foto saat ini</div>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                                   id="foto" name="foto" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, JPEG. Max: 2MB. Kosongkan jika tidak ingin mengubah foto.</div>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="preview-container" class="mt-3" style="display: none;">
                                <img id="preview-image" src="" alt="Preview" class="img-thumbnail" style="max-width: 100%; max-height: 300px;">
                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removePreview()">
                                    <i class="fas fa-times"></i> Hapus Foto Baru
                                </button>
                            </div>
                        </div>

                        @if(auth()->user()->isAdmin() || auth()->user()->isGuru())
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="draft" {{ old('status', $artikel->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="pending" {{ old('status', $artikel->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="publish" {{ old('status', $artikel->status) == 'publish' ? 'selected' : '' }}>Publish</option>
                                    <option value="rejected" {{ old('status', $artikel->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                        @else
                            <div class="mb-3">
                                <label class="form-label">Status Saat Ini</label>
                                <div class="form-control-plaintext">
                                    @if($artikel->status === 'pending')
                                        <span class="badge bg-warning">Menunggu Moderasi</span>
                                    @elseif($artikel->status === 'publish')
                                        <span class="badge bg-success">Published</span>
                                    @elseif($artikel->status === 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">Draft</span>
                                    @endif
                                </div>
                                @if($artikel->status === 'rejected')
                                    <div class="form-text text-warning">
                                        Artikel akan kembali ke status "Menunggu Moderasi" setelah Anda update.
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> 
                                {{ auth()->user()->isSiswa() && $artikel->status === 'rejected' ? 'Kirim Ulang untuk Moderasi' : 'Update Artikel' }}
                            </button>
                            <a href="{{ route('artikel.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Preview foto
document.getElementById('foto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Validasi ukuran file (max 2MB)
        if (file.size > 2048000) {
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            this.value = '';
            return;
        }
        
        // Validasi tipe file
        if (!file.type.match('image.*')) {
            alert('File harus berupa gambar!');
            this.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-image').src = e.target.result;
            document.getElementById('preview-container').style.display = 'block';
            // Sembunyikan foto lama
            const currentPhoto = document.getElementById('current-photo');
            if (currentPhoto) currentPhoto.style.display = 'none';
        }
        reader.readAsDataURL(file);
    }
});

function removePreview() {
    document.getElementById('foto').value = '';
    document.getElementById('preview-container').style.display = 'none';
    document.getElementById('preview-image').src = '';
    // Tampilkan kembali foto lama
    const currentPhoto = document.getElementById('current-photo');
    if (currentPhoto) currentPhoto.style.display = 'block';
}
</script>
@endsection