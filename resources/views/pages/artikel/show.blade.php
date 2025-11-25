@extends('layout.main')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <article class="mb-4">
                <header class="mb-4">
                    <h1 class="fw-bolder mb-1">{{ $artikel->judul }}</h1>
                    
                    <div class="text-muted fst-italic mb-2">
                        <i class="fas fa-user"></i> {{ $artikel->user->name }} • 
                        <i class="fas fa-calendar"></i> {{ $artikel->created_at->format('d F Y') }} • 
                        <span class="badge bg-primary">{{ $artikel->kategori->nama_kategori }}</span>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        @auth
                        <button class="btn btn-outline-danger btn-sm me-2 like-btn" 
                                data-artikel-id="{{ $artikel->id }}"
                                data-liked="{{ $artikel->isLikedBy(auth()->user()) ? 'true' : 'false' }}">
                            <i class="fas fa-heart {{ $artikel->isLikedBy(auth()->user()) ? 'text-danger' : '' }}"></i>
                            <span class="like-count">{{ $artikel->likesCount() }}</span> Suka
                        </button>
                        @else
                        <span class="text-muted">
                            <i class="fas fa-heart"></i> {{ $artikel->likesCount() }} Suka
                        </span>
                        @endauth
                        
                        <a href="{{ route('artikel.download.pdf', $artikel) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-download"></i> Download
                        </a>
                        
                        <span class="text-muted ms-3">
                            <i class="fas fa-eye"></i> {{ rand(50, 500) }} Views
                        </span>
                    </div>
                </header>

                @if($artikel->foto)
                <figure class="mb-4">
                    <img class="img-fluid rounded" src="{{ asset('storage/' . $artikel->foto) }}" alt="{{ $artikel->judul }}" />
                </figure>
                @endif

                <section class="mb-5">
                    <div class="article-content" style="line-height: 1.8; font-size: 1.1rem;">
                        {!! nl2br(e($artikel->isi)) !!}
                    </div>
                </section>
            </article>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Artikel Terkait -->
            <div class="card mb-4">
                <div class="card-header">Artikel Terkait</div>
                <div class="card-body">
                    @foreach($artikelTerkait as $related)
                    <div class="d-flex mb-3">
                        @if($related->foto)
                        <img src="{{ asset('storage/' . $related->foto) }}" alt="{{ $related->judul }}" 
                             class="me-3 rounded" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                        <div class="me-3 bg-light rounded d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-image text-muted"></i>
                        </div>
                        @endif
                        <div>
                            <h6 class="mb-1">
                                <a href="{{ route('artikel.show.public', $related) }}" class="text-decoration-none">
                                    {{ Str::limit($related->judul, 50) }}
                                </a>
                            </h6>
                            <small class="text-muted">{{ $related->created_at->format('d/m/Y') }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Kategori -->
            <div class="card mb-4">
                <div class="card-header">Kategori</div>
                <div class="card-body">
                    @foreach($kategoris as $kategori)
                    <a href="{{ route('kategori.show.public', $kategori) }}" class="badge bg-secondary text-decoration-none me-1 mb-1">
                        {{ $kategori->nama_kategori }} ({{ $kategori->artikels_count }})
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Artikel Populer -->
            <div class="card">
                <div class="card-header">Artikel Populer</div>
                <div class="card-body">
                    @foreach($artikelPopuler as $populer)
                    <div class="mb-3">
                        <h6 class="mb-1">
                            <a href="{{ route('artikel.show.public', $populer) }}" class="text-decoration-none">
                                {{ Str::limit($populer->judul, 60) }}
                            </a>
                        </h6>
                        <small class="text-muted">
                            <i class="fas fa-heart text-danger"></i> {{ $populer->likesCount() }} • 
                            {{ $populer->created_at->format('d/m/Y') }}
                        </small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@auth
<script>
document.addEventListener('DOMContentLoaded', function() {
    const likeBtn = document.querySelector('.like-btn');
    
    if (likeBtn) {
        likeBtn.addEventListener('click', function() {
            const artikelId = this.dataset.artikelId;
            
            fetch(`/artikel/${artikelId}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                const icon = this.querySelector('i');
                const count = this.querySelector('.like-count');
                
                if (data.liked) {
                    icon.classList.add('text-danger');
                    this.classList.remove('btn-outline-danger');
                    this.classList.add('btn-danger');
                } else {
                    icon.classList.remove('text-danger');
                    this.classList.remove('btn-danger');
                    this.classList.add('btn-outline-danger');
                }
                
                count.textContent = data.count;
                this.dataset.liked = data.liked;
            });
        });
    }
});
</script>
@endauth
@endsection