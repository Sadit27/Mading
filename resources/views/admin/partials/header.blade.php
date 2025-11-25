<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand ps-3" href="{{ route('dashboard') }}">
        <i class="fas fa-graduation-cap me-1"></i>E-Mading
    </a>
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-2 text-white" id="sidebarToggle" href="#!">
        <i class="fas fa-bars"></i>
    </button>
    
    <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0" action="{{ route('dashboard.search') }}" method="GET">
        <div class="input-group">
            <input class="form-control" type="text" name="q" placeholder="Cari artikel..." aria-label="Search" value="{{ request('q') }}" />
            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
        </div>
    </form>
    
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
        <!-- Notification Dropdown (Hanya untuk Siswa) -->
        @if(auth()->user()->isSiswa())
        <li class="nav-item dropdown">
            @php
                $unreadNotifications = \App\Models\Notification::where('user_id', auth()->id())
                    ->where('is_read', false)
                    ->count();
                $recentNotifications = \App\Models\Notification::where('user_id', auth()->id())
                    ->latest()
                    ->take(5)
                    ->get();
            @endphp
            <a class="nav-link dropdown-toggle position-relative" id="notificationDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-bell fa-fw"></i>
                @if($unreadNotifications > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $unreadNotifications }}
                        <span class="visually-hidden">unread notifications</span>
                    </span>
                @endif
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown" style="min-width: 300px;">
                <li>
                    <h6 class="dropdown-header">
                        <i class="fas fa-bell me-2"></i>Notifikasi
                        @if($unreadNotifications > 0)
                            <span class="badge bg-danger ms-2">{{ $unreadNotifications }}</span>
                        @endif
                    </h6>
                </li>
                <li><hr class="dropdown-divider" /></li>
                @forelse($recentNotifications as $notif)
                    <li>
                        <a class="dropdown-item {{ $notif->is_read ? '' : 'bg-light' }}" href="{{ route('notifications.index') }}">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-{{ $notif->type == 'approved' ? 'check-circle text-success' : 'times-circle text-danger' }} me-2 mt-1"></i>
                                <div class="flex-grow-1">
                                    <div class="small">{{ Str::limit($notif->message, 50) }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $notif->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </a>
                    </li>
                @empty
                    <li>
                        <span class="dropdown-item text-muted text-center">
                            <i class="fas fa-inbox me-2"></i>Tidak ada notifikasi
                        </span>
                    </li>
                @endforelse
                @if($recentNotifications->count() > 0)
                    <li><hr class="dropdown-divider" /></li>
                    <li>
                        <a class="dropdown-item text-center text-primary" href="{{ route('notifications.index') }}">
                            <i class="fas fa-eye me-2"></i>Lihat Semua Notifikasi
                        </a>
                    </li>
                @endif
            </ul>
        </li>
        @endif
        
        <!-- User Dropdown -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user fa-fw"></i> {{ auth()->user()->name ?? 'User' }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <li>
                    <span class="dropdown-item-text">
                        <small class="text-muted">{{ ucfirst(auth()->user()->role) }}</small>
                    </span>
                </li>
                <li><hr class="dropdown-divider" /></li>
                <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a></li>
                <li><a class="dropdown-item" href="{{ route('home') }}">
                    <i class="fas fa-home me-2"></i>Lihat Website
                </a></li>
                <li><hr class="dropdown-divider" /></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>