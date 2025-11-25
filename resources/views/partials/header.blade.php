<nav class="navbar navbar-expand-lg navbar-light modern-navbar">
    <div class="container">
        <a class="navbar-brand brand-logo" href="{{ route('home') }}">
            <i class="fas fa-graduation-cap me-2"></i>
            <span class="brand-text">E-Mading</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link nav-link-modern" href="{{ route('home') }}">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-modern" href="#artikel">
                        <i class="fas fa-newspaper me-1"></i>Artikel
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-modern" href="#kategori">
                        <i class="fas fa-tags me-1"></i>Kategori
                    </a>
                </li>
            </ul>
            
            <!-- Search Form -->
            <form class="d-flex me-3" method="GET" action="{{ route('search') }}">
                <div class="search-box">
                    <input class="form-control search-input-nav" type="search" name="q" 
                           placeholder="Cari artikel..." value="{{ request('q') }}">
                    <button class="btn search-btn" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
            
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary btn-sm me-2 dashboard-btn" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <span class="nav-link user-info">
                            <i class="fas fa-user-circle me-1"></i>{{ auth()->user()->name }}
                        </span>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary login-btn" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<style>
/* Modern Clean Navbar */
.modern-navbar {
    background: rgba(255, 255, 255, 0.95) !important;
    backdrop-filter: blur(10px);
    box-shadow: 0 2px 20px rgba(0,0,0,0.1);
    padding: 15px 0;
    transition: all 0.3s ease;
    border-bottom: 1px solid rgba(0,0,0,0.1);
}

.modern-navbar.scrolled {
    padding: 10px 0;
    background: rgba(255, 255, 255, 0.98) !important;
    box-shadow: 0 2px 30px rgba(0,0,0,0.15);
}

.brand-logo {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2c3e50 !important;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
    text-decoration: none;
}

.brand-logo:hover {
    transform: scale(1.05);
    color: #3498db !important;
}

.brand-text {
    background: linear-gradient(45deg, #3498db, #2ecc71);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.nav-link-modern {
    color: #2c3e50 !important;
    font-weight: 500;
    padding: 8px 16px !important;
    border-radius: 25px;
    transition: all 0.3s ease;
    margin: 0 5px;
}

.nav-link-modern:hover {
    color: #3498db !important;
    background: rgba(52, 152, 219, 0.1);
    transform: translateY(-2px);
}

.search-box {
    position: relative;
    display: flex;
}

.search-input-nav {
    border-radius: 25px;
    border: 2px solid #e9ecef;
    background: white;
    color: #2c3e50;
    padding: 8px 20px;
    width: 250px;
    transition: all 0.3s ease;
}

.search-input-nav::placeholder {
    color: #7f8c8d;
}

.search-input-nav:focus {
    background: white;
    border-color: #3498db;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    color: #2c3e50;
}

.search-btn {
    background: linear-gradient(45deg, #3498db, #2ecc71);
    border: none;
    border-radius: 25px;
    color: white;
    padding: 8px 15px;
    margin-left: 5px;
    transition: all 0.3s ease;
}

.search-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
}

.dashboard-btn {
    border-radius: 25px;
    padding: 8px 16px;
    font-weight: 500;
    transition: all 0.3s ease;
    background: linear-gradient(45deg, #3498db, #2ecc71);
    border: none;
}

.dashboard-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
}

.login-btn {
    border-radius: 25px;
    padding: 8px 20px;
    font-weight: 500;
    background: linear-gradient(45deg, #3498db, #2ecc71);
    border: none;
    transition: all 0.3s ease;
}

.login-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
}

.user-info {
    color: #2c3e50 !important;
    font-weight: 500;
    padding: 8px 16px !important;
    border-radius: 25px;
    background: rgba(52, 152, 219, 0.1);
}

/* Responsive */
@media (max-width: 768px) {
    .search-input-nav {
        width: 200px;
    }
    
    .brand-text {
        display: none;
    }
}
</style>

<script>
// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.modern-navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});
</script>