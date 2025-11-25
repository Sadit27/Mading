@extends('layout.main')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Selamat Datang di E-Mading</h1>
            <p class="hero-subtitle">Platform Digital Mading Sekolah</p>
            <div class="hero-buttons">
                <a href="#artikel" class="btn btn-primary btn-lg me-3">
                    <i class="fas fa-newspaper me-2"></i>Lihat Artikel
                </a>
                <a href="#kategori" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-tags me-2"></i>Kategori
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-primary">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <h3 class="stat-number" data-count="{{ $totalArtikel }}">0</h3>
                    <p class="stat-label">Total Artikel</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3 class="stat-number" data-count="{{ $totalKategori }}">0</h3>
                    <p class="stat-label">Kategori</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="stat-number" data-count="{{ $totalPenulis }}">0</h3>
                    <p class="stat-label">Penulis Aktif</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-danger">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="stat-number" data-count="{{ $totalLikes }}">0</h3>
                    <p class="stat-label">Total Likes</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Artikel Terbaru -->
<section id="artikel" class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <span class="badge bg-primary mb-2">Terbaru</span>
                <h2 class="fw-bold mb-3">Artikel Terbaru</h2>
                <p class="text-muted">Baca artikel dan informasi terbaru dari komunitas sekolah</p>
            </div>
        </div>
        
        <div class="row">
            @forelse($artikelTerbaru as $artikel)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="article-card">
                    <div class="article-image">
                        @if($artikel->foto)
                        <img src="{{ asset('storage/' . $artikel->foto) }}" alt="{{ $artikel->judul }}">
                        @else
                        <div class="article-placeholder">
                            <i class="fas fa-image"></i>
                        </div>
                        @endif
                        <div class="article-overlay">
                            <a href="{{ route('artikel.show.public', $artikel) }}" class="btn btn-light btn-sm">
                                <i class="fas fa-eye me-1"></i>Baca
                            </a>
                        </div>
                    </div>
                    
                    <div class="article-content">
                        <div class="article-meta">
                            <span class="badge bg-primary">{{ $artikel->kategori->nama_kategori }}</span>
                            <span class="article-date">
                                <i class="fas fa-calendar me-1"></i>{{ $artikel->created_at->format('d M Y') }}
                            </span>
                        </div>
                        
                        <h5 class="article-title">
                            <a href="{{ route('artikel.show.public', $artikel) }}">{{ $artikel->judul }}</a>
                        </h5>
                        
                        <p class="article-excerpt">{{ Str::limit(strip_tags($artikel->isi), 100) }}</p>
                        
                        <div class="article-footer">
                            <div class="author-info">
                                <i class="fas fa-user-circle me-1"></i>
                                <span>{{ $artikel->user->name }}</span>
                            </div>
                            <div class="article-stats">
                                <span class="like-count">
                                    <i class="fas fa-heart text-danger me-1"></i>{{ $artikel->likesCount() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="empty-state">
                    <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                    <h4>Belum Ada Artikel</h4>
                    <p class="text-muted">Artikel akan muncul di sini setelah dipublikasikan.</p>
                </div>
            </div>
            @endforelse
        </div>
        
        @if($artikelTerbaru->count() > 0)
        <div class="text-center mt-4">
            <a href="{{ route('search') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>Lihat Semua Artikel
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Kategori -->
<section id="kategori" class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <span class="badge bg-success mb-2">Kategori</span>
                <h2 class="fw-bold mb-3">Jelajahi Berdasarkan Kategori</h2>
                <p class="text-muted">Temukan artikel sesuai minat dan kebutuhan Anda</p>
            </div>
        </div>
        
        <div class="row">
            @foreach($kategoris as $kategori)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <a href="{{ route('kategori.show.public', $kategori) }}" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <h5 class="category-name">{{ $kategori->nama_kategori }}</h5>
                    <p class="category-count">{{ $kategori->artikels_count }} Artikel</p>
                    <div class="category-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
/* Hero Section - Clean Background */
.hero-section {
    min-height: 100vh;
    display: flex;
    align-items: center;
    position: relative;
}

.hero-bg {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: url('{{ asset('assets/img/a.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    image-rendering: -webkit-optimize-contrast;
    image-rendering: crisp-edges;
    z-index: 1;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(44, 62, 80, 0.2) 0%, rgba(52, 73, 94, 0.2) 100%);
    z-index: 2;
}

.hero-content {
    position: relative;
    z-index: 3;
    text-align: center;
    color: white;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: bold;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.hero-subtitle {
    font-size: 1.5rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

/* Clean Buttons */
.btn-light {
    background: rgba(255, 255, 255, 0.95);
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-light:hover {
    background: rgba(255, 255, 255, 1);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.btn-outline-light {
    background: rgba(255, 255, 255, 0.1);
    border: 2px solid rgba(255, 255, 255, 0.3);
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-outline-light:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: rgba(255, 255, 255, 0.5);
    transform: translateY(-2px);
}

/* Stats Section */
.stats-section {
    margin-top: -50px;
    position: relative;
    z-index: 10;
}

.stat-card {
    background: white;
    border-radius: 15px;
    padding: 30px 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    color: white;
    font-size: 1.5rem;
}

.stat-icon.bg-primary {
    background: linear-gradient(45deg, #3498db, #2ecc71) !important;
}

.stat-icon.bg-success {
    background: linear-gradient(45deg, #27ae60, #2ecc71) !important;
}

.stat-icon.bg-warning {
    background: linear-gradient(45deg, #f39c12, #e67e22) !important;
}

.stat-icon.bg-danger {
    background: linear-gradient(45deg, #e74c3c, #c0392b) !important;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    margin: 10px 0;
    color: #333;
}

.stat-label {
    color: #666;
    margin: 0;
}

/* Article Cards */
.article-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    height: 100%;
}

.article-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.article-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.article-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.article-card:hover .article-image img {
    transform: scale(1.05);
}

.article-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, #f8f9fa, #e9ecef);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: #dee2e6;
}

.article-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.article-card:hover .article-overlay {
    opacity: 1;
}

.article-content {
    padding: 25px;
}

.article-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.article-date {
    font-size: 0.85rem;
    color: #666;
}

.article-title a {
    color: #333;
    text-decoration: none;
    font-weight: 600;
    line-height: 1.4;
}

.article-title a:hover {
    color: #3498db;
}

.article-excerpt {
    color: #666;
    line-height: 1.6;
    margin: 15px 0;
}

.article-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 15px;
    border-top: 1px solid #f0f0f0;
}

.author-info {
    font-size: 0.9rem;
    color: #666;
}

.like-count {
    font-size: 0.9rem;
    color: #666;
}

/* Category Cards */
.category-card {
    display: block;
    background: white;
    border-radius: 15px;
    padding: 30px 25px;
    text-decoration: none;
    color: #333;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    color: #333;
}

.category-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(45deg, #3498db, #2ecc71);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 1.5rem;
}

.category-name {
    font-weight: 600;
    margin-bottom: 10px;
    text-align: center;
}

.category-count {
    color: #666;
    margin: 0;
    text-align: center;
}

.category-arrow {
    position: absolute;
    top: 20px;
    right: 20px;
    opacity: 0;
    transition: all 0.3s ease;
}

.category-card:hover .category-arrow {
    opacity: 1;
    transform: translateX(5px);
}

/* Empty State */
.empty-state {
    padding: 60px 20px;
}



/* Responsive */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-subtitle {
        font-size: 1.2rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Display numbers directly without animation
    const counters = document.querySelectorAll('.stat-number');
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-count'));
        counter.textContent = target;
    });
});
</script>
@endsection