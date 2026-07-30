<style>
:root {
    --sidebar-bg: linear-gradient(180deg, #020617 0%, #0f172a 45%, #1e3a8a 100%);
    --sidebar-width: 260px;
    --blue: #3b82f6;
    --blue-dark: #1d4ed8;
    --blue-soft: rgba(59, 130, 246, 0.15);
    --text-muted: rgba(255, 255, 255, 0.65);
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: var(--sidebar-width);
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: var(--sidebar-bg);
    box-shadow: 8px 0 30px rgba(0, 0, 0, 0.35);
    z-index: 1040;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
    overflow: hidden;
}

.sidebar::before {
    content: "";
    position: absolute;
    width: 200px;
    height: 200px;
    background: rgba(59, 130, 246, 0.18);
    filter: blur(60px);
    top: -40px;
    right: -60px;
    pointer-events: none;
}

/* ===== LOGO ===== */
.sidebar-brand {
    padding: 1.5rem 1.25rem 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.9rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    text-decoration: none;
}

.sidebar-logo {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    background: linear-gradient(145deg, #3b82f6, #1d4ed8);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.18),
                0 10px 25px rgba(37, 99, 235, 0.4);
    overflow: hidden;
    flex-shrink: 0;
}

.sidebar-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.sidebar-brand-text {
    font-size: 1.25rem;
    font-weight: 900;
    letter-spacing: 0.5px;
    background: linear-gradient(90deg, #ffffff, #93c5fd);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* ===== MENU ===== */
.sidebar-menu {
    flex: 1;
    padding: 1.25rem 0.9rem;
    overflow-y: auto;
}

.sidebar-link {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    padding: 0.85rem 1.1rem;
    margin-bottom: 0.35rem;
    border-radius: 14px;
    color: var(--text-muted) !important;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.25s ease;
    position: relative;
}

.sidebar-link i {
    font-size: 1.2rem;
    width: 24px;
    text-align: center;
    transition: 0.25s;
}

.sidebar-link:hover {
    background: var(--blue-soft);
    color: #ffffff !important;
    transform: translateX(4px);
}

.sidebar-link:hover i {
    transform: scale(1.15);
}

.sidebar-link.active {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: #ffffff !important;
    box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
}

.sidebar-link.active i {
    transform: scale(1.1);
}

/* ===== USER FOOTER ===== */
.sidebar-footer {
    padding: 1rem 1rem 1.4rem;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.user-card {
    background: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 16px;
    padding: 0.85rem 1rem;
    display: flex;
    align-items: center;
    gap: 0.8rem;
    margin-bottom: 0.75rem;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.15rem;
    flex-shrink: 0;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.35);
}

.user-info {
    flex: 1;
    min-width: 0;
}

.user-name {
    color: #ffffff;
    font-weight: 700;
    font-size: 0.9rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-role {
    color: rgba(255, 255, 255, 0.55);
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

.btn-logout {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.7rem;
    border-radius: 12px;
    background: rgba(239, 68, 68, 0.12);
    border: 1px solid rgba(239, 68, 68, 0.25);
    color: #fca5a5 !important;
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.25s ease;
}

.btn-logout:hover {
    background: #ef4444;
    color: white !important;
    box-shadow: 0 0 20px rgba(239, 68, 68, 0.4);
}

/* ===== CONTENT OFFSET (PENTING!) ===== */
.main-content {
    margin-left: var(--sidebar-width);
    min-height: 100vh;
    transition: margin-left 0.3s ease;
    width: calc(100% - var(--sidebar-width)); /* biar tidak overflow */
}

/* ===== MOBILE TOGGLE ===== */
.sidebar-toggle {
    display: none;
    position: fixed;
    top: 1rem;
    left: 1rem;
    z-index: 1050;
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
    border: none;
    color: white;
    font-size: 1.3rem;
    box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
}

@media (max-width: 991.98px) {
    .sidebar {
        transform: translateX(-100%);
    }
    .sidebar.show {
        transform: translateX(0);
    }
    .main-content {
        margin-left: 0;
        width: 100%;
    }
    .sidebar-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(2, 6, 23, 0.6);
        z-index: 1035;
    }
    .sidebar-overlay.show {
        display: block;
    }
}
</style>

{{-- Toggle Button (Mobile) --}}
<button class="sidebar-toggle" id="sidebarToggle" type="button">
    <i class="bi bi-list"></i>
</button>

{{-- Overlay (Mobile) --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
    {{-- Brand --}}
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Kodenie">
            {{-- Ganti path logo sesuai file kamu --}}
        </div>
        <span class="sidebar-brand-text">RIFKIPOS</span>
    </a>

    {{-- Menu --}}
    <nav class="sidebar-menu">
        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ Request::is('dashboard*') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        @php
            $userRole = '';
            if (Auth::check() && Auth::user()->role) {
                $userRole = strtolower(Auth::user()->role->name);
            }
        @endphp

        @if(Auth::check() && $userRole == 'admin')
            <a href="{{ route('admin.users') }}"
               class="sidebar-link {{ Request::is('admin/users*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Users</span>
            </a>
        @endif

        <a href="{{ route('produk.index') }}"
           class="sidebar-link {{ Request::is('produk*') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill"></i>
            <span>Produk</span>
        </a>

        <a href="{{ route('penjualan.index') }}"
           class="sidebar-link {{ Request::is('penjualan*') ? 'active' : '' }}">
            <i class="bi bi-cart-check-fill"></i>
            <span>Penjualan</span>
        </a>
    </nav>

    {{-- User + Logout --}}
    @auth
    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="user-info">
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-role">{{ optional(Auth::user()->role)->name ?? 'Staff' }}</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-power"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
    @endauth
</aside>

{{-- Script Toggle Mobile --}}
<script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    }

    toggleBtn?.addEventListener('click', toggleSidebar);
    overlay?.addEventListener('click', toggleSidebar);
</script>