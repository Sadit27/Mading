<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Core</div>
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>
                
                @if(auth()->user()->isAdmin())
                    {{-- Admin Menu --}}
                    <div class="sb-sidenav-menu-heading">E-Mading</div>
                    @php
                        $pendingCount = \App\Models\Artikel::whereIn('status', ['pending', 'draft'])->count();
                    @endphp
                    <a class="nav-link" href="{{ route('artikel.verifikasi') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-clipboard-check"></i></div>
                        Verifikasi Artikel
                        @if($pendingCount > 0)
                            <span class="badge bg-danger ms-2">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    <a class="nav-link" href="{{ route('artikel.index') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-newspaper"></i></div>
                        Semua Artikel
                    </a>
                    <a class="nav-link" href="{{ route('kategori.index') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                        Kategori
                    </a>
                    
                    <div class="sb-sidenav-menu-heading">Management</div>
                    <a class="nav-link" href="{{ route('users.index') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                        Users
                    </a>
                    <a class="nav-link" href="{{ route('laporan') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-chart-bar"></i></div>
                        Laporan
                    </a>
                    
                    <div class="sb-sidenav-menu-heading">Public</div>
                    <a class="nav-link" href="{{ route('home') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-globe"></i></div>
                        Lihat E-Mading
                    </a>
                    
                @elseif(auth()->user()->isGuru())
                    {{-- Guru Menu --}}
                    <div class="sb-sidenav-menu-heading">E-Mading</div>
                    @php
                        $pendingCount = \App\Models\Artikel::whereIn('status', ['pending', 'draft'])->count();
                    @endphp
                    <a class="nav-link" href="{{ route('artikel.verifikasi') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-clipboard-check"></i></div>
                        Verifikasi Artikel
                        @if($pendingCount > 0)
                            <span class="badge bg-danger ms-2">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    <a class="nav-link" href="{{ route('artikel.index') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-newspaper"></i></div>
                        Semua Artikel
                    </a>
                    <a class="nav-link" href="{{ route('artikel.create') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-plus"></i></div>
                        Buat Artikel
                    </a>
                    <a class="nav-link" href="{{ route('kategori.index') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                        Kategori
                    </a>
                    
                    <div class="sb-sidenav-menu-heading">Public</div>
                    <a class="nav-link" href="{{ route('home') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-globe"></i></div>
                        Lihat E-Mading
                    </a>
                    
                @else
                    {{-- Siswa Menu --}}
                    <div class="sb-sidenav-menu-heading">E-Mading</div>
                    <a class="nav-link" href="{{ route('artikel.index') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-newspaper"></i></div>
                        Artikel Saya
                    </a>
                    <a class="nav-link" href="{{ route('artikel.create') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-plus"></i></div>
                        Buat Artikel
                    </a>
                    <a class="nav-link" href="{{ route('notifications.index') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-bell"></i></div>
                        Notifikasi
                        @php
                            $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                        @endphp
                        @if($unreadCount > 0)
                            <span class="badge bg-danger ms-2">{{ $unreadCount }}</span>
                        @endif
                    </a>
                    
                    <div class="sb-sidenav-menu-heading">Public</div>
                    <a class="nav-link" href="{{ route('home') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-globe"></i></div>
                        Lihat E-Mading
                    </a>
                @endif
            </div>
        </div>
    </nav>
</div>