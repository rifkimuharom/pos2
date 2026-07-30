@extends('layouts.app')

@section('title', 'Dashboard - POS System')

@section('content')

@include('layouts.navbar')

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #020617 0%, #1e3a8a 48%, #3b82f6 100%);
        --blue-soft: #dbeafe;
        --blue-text: #1d4ed8;
        --blue-accent: #2563eb;
        --text-primary: #0f172a;
        --text-secondary: #64748b;
        --card-border: #e2e8f0;
        --radius-lg: 20px;
        --transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ===== BACKGROUND HALAMAN (PAKSA TIDAK PUTIH) ===== */
    body,
    html {
        background: 
            radial-gradient(ellipse at top, #c7d2fe 0%, transparent 50%),
            linear-gradient(180deg, #e0e7ff 0%, #eef2ff 40%, #f1f5f9 100%) !important;
        background-attachment: fixed !important;
        min-height: 100vh !important;
    }

    .container,
    .container-fluid,
    main,
    .content,
    #content,
    .page-content,
    .wrapper {
        background: transparent !important;
    }

    /* ===== HEADER ===== */
    .dashboard-header-banner {
        background: var(--primary-gradient);
        border-radius: var(--radius-lg);
        padding: 2.4rem 2.2rem;
        color: #fff;
        box-shadow: 0 22px 50px rgba(37, 99, 235, 0.28);
        position: relative;
        overflow: hidden;
    }

    .dashboard-header-banner::before {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        background: rgba(59, 130, 246, 0.28);
        filter: blur(80px);
        right: 30px;
        bottom: -100px;
        pointer-events: none;
    }

    .dashboard-header-banner::after {
        content: "";
        position: absolute;
        top: -45%;
        right: -6%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 50%;
        pointer-events: none;
    }

    .date-badge {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 50px;
        padding: 0.42rem 1.05rem;
        font-size: 0.82rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-quick-action {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #fff;
        border-radius: 13px;
        padding: 0.7rem 1.3rem;
        font-weight: 600;
        font-size: 0.875rem;
        transition: var(--transition);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.15);
    }

    .btn-quick-action:hover {
        background: #ffffff;
        color: var(--blue-text);
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.18);
    }

    /* ===== CARDS ===== */
    .dashboard-card {
        border-radius: 18px;
        border: 1px solid rgba(226, 232, 240, 0.9);
        background: linear-gradient(160deg, #ffffff 0%, #f8fafc 100%);
        transition: var(--transition);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        position: relative;
        overflow: hidden;
    }

    .dashboard-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 22px 45px rgba(37, 99, 235, 0.15);
        border-color: rgba(37, 99, 235, 0.28);
    }

    .dashboard-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(125deg, rgba(59, 130, 246, 0.09), transparent 48%);
        opacity: 0;
        transition: 0.4s;
        pointer-events: none;
    }

    .dashboard-card:hover::before {
        opacity: 1;
    }

    .card-top-accent {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }

    .icon-box-modern {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
        transition: var(--transition);
        box-shadow: 0 7px 18px rgba(37, 99, 235, 0.14);
    }

    .dashboard-card:hover .icon-box-modern {
        transform: scale(1.08);
    }

    .bg-blue-subtle-custom {
        background-color: var(--blue-soft) !important;
        color: var(--blue-text) !important;
    }

    .section-title {
        color: var(--text-primary);
        font-weight: 800;
        letter-spacing: -0.3px;
    }

    /* ===== TABLE ===== */
    .table-custom {
        margin-bottom: 0;
    }

    .table-custom thead {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .table-custom th {
        color: var(--text-secondary);
        font-size: 0.71rem;
        text-transform: uppercase;
        letter-spacing: 0.75px;
        font-weight: 700;
        padding: 0.95rem 1.25rem;
        border: none;
    }

    .table-custom td {
        padding: 1.05rem 1.25rem;
        color: var(--text-primary);
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
        vertical-align: middle;
    }

    .table-custom tbody tr {
        transition: var(--transition);
    }

    .table-custom tbody tr:hover {
        background-color: rgba(59, 130, 246, 0.045);
    }

    .table-custom tbody tr:last-child td {
        border-bottom: none;
    }

    /* ===== ACTION TILE ===== */
    .action-tile {
        display: flex;
        align-items: center;
        gap: 0.95rem;
        padding: 0.95rem 1.15rem;
        border-radius: 13px;
        border: 1px solid var(--card-border);
        background-color: #f8fafc;
        text-decoration: none;
        color: var(--text-primary);
        font-weight: 600;
        font-size: 0.875rem;
        transition: var(--transition);
    }

    .action-tile:hover {
        background-color: #ffffff;
        border-color: var(--blue-accent);
        color: var(--blue-text);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.12);
        transform: translateX(6px);
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        padding: 3.2rem 1.5rem;
        text-align: center;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 2.6rem;
        margin-bottom: 0.8rem;
        opacity: 0.65;
    }

    /* ===== MOBILE ===== */
    @media (max-width: 768px) {
        .dashboard-header-banner {
            padding: 1.6rem;
        }
        .dashboard-header-banner h1 {
            font-size: 1.5rem !important;
        }
        .dashboard-card {
            border-radius: 16px;
        }
    }
</style>

<div class="container py-4">

    {{-- ===================== HEADER BANNER ===================== --}}
    <div class="dashboard-header-banner mb-4">
        <div class="row align-items-center g-3 position-relative" style="z-index: 1;">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <div class="date-badge">
                        <i class="bi bi-calendar3"></i>
                        <span>Hari ini &bull; {{ $tanggalHariIni->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <div class="date-badge">
                        <i class="bi bi-clock-history"></i>
                        <span id="liveClock">00:00:00 WIB</span>
                    </div>
                </div>
                <h1 class="fw-bold text-white mb-2 fs-2">
                    WELCOME TO POS
                </h1>
                <p class="text-white-50 mb-0" style="opacity: 0.9;">
                    Ringkasan aktivitas transaksi
                </p>
            </div>

            <div class="col-lg-5 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="{{ route('penjualan.index') }}" class="btn-quick-action">
                    <i class="bi bi-cart-plus fs-5"></i> Kasir / Transaksi
                </a>
                <a href="{{ route('produk.index') }}" class="btn-quick-action">
                    <i class="bi bi-box-seam fs-5"></i> Kelola Produk
                </a>
            </div>
        </div>
    </div>

    {{-- ===================== PENJUALAN HARI INI ===================== --}}
    @can('viewAny', App\Models\User::class)
    <div class="d-flex align-items-center mb-3">
        <div class="icon-box-modern bg-blue-subtle-custom me-3">
            <i class="bi bi-graph-up-arrow"></i>
        </div>
        <div>
            <h4 class="section-title mb-0 fs-5">Penjualan Hari Ini</h4>
            <span class="text-muted small">Rincian performa keuangan harian</span>
        </div>
    </div>

    <div class="row g-3 mb-4">
        {{-- Total Pendapatan --}}
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-card h-100 p-3">
                <div class="card-top-accent bg-primary"></div>
                <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Total Pendapatan</span>
                        <div class="icon-box-modern bg-blue-subtle-custom">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2 text-dark fs-3">
                        Rp {{ number_format($ringkasan['total_penjualan'] ?? 0, 0, ',', '.') }}
                    </h3>
                    <span class="badge bg-primary-subtle text-primary rounded-pill fw-semibold" style="font-size: 0.75rem;">
                        <i class="bi bi-arrow-up-short"></i> Omset Hari Ini
                    </span>
                </div>
            </div>
        </div>

        {{-- Jumlah Transaksi --}}
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('penjualan.index') }}" class="text-decoration-none">
                <div class="card dashboard-card h-100 p-3">
                    <div class="card-top-accent bg-info"></div>
                    <div class="card-body p-0">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="text-muted small fw-bold text-uppercase">Jumlah Transaksi</span>
                            <div class="icon-box-modern bg-info-subtle text-info">
                                <i class="bi bi-receipt"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold mb-2 text-dark fs-3">
                            {{ number_format($ringkasan['total_transaksi'] ?? 0, 0, ',', '.') }}
                            <span class="fs-6 text-muted fw-normal">Transaksi</span>
                        </h3>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-muted small">Total pesanan selesai</span>
                            <span class="text-info small fw-bold">Lihat Semua <i class="bi bi-arrow-right"></i></span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Tunai --}}
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-card h-100 p-3">
                <div class="card-top-accent bg-success"></div>
                <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Tunai (Cash)</span>
                        <div class="icon-box-modern bg-success-subtle text-success">
                            <i class="bi bi-wallet2"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-success mb-2 fs-3">
                        Rp {{ number_format($ringkasan['total_cash'] ?? 0, 0, ',', '.') }}
                    </h3>
                    <span class="text-muted small">Uang di laci kasir</span>
                </div>
            </div>
        </div>

        {{-- Non Tunai --}}
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-card h-100 p-3">
                <div class="card-top-accent bg-primary"></div>
                <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Non Tunai (QRIS/TF)</span>
                        <div class="icon-box-modern bg-primary-subtle text-primary">
                            <i class="bi bi-credit-card"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-primary mb-2 fs-3">
                        Rp {{ number_format($ringkasan['total_non_tunai'] ?? 0, 0, ',', '.') }}
                    </h3>
                    <span class="text-muted small">Transfer / QRIS</span>
                </div>
            </div>
        </div>
    </div>
    @endcan

    {{-- ===================== PRODUK TERLARIS + PINTASAN ===================== --}}
    <div class="row g-4 mb-4">
        {{-- Best Seller --}}
        <div class="col-lg-8">
            <div class="card dashboard-card h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box-modern bg-blue-subtle-custom" style="width:42px;height:42px;font-size:1.1rem;">
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark fs-5">Produk Terlaris (Best Seller)</h5>
                            <span class="text-muted small">Item dengan performa penjualan tertinggi</span>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0 mt-2">
                    <div class="table-responsive">
                        <table class="table table-custom align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Nama Produk</th>
                                    <th>Sisa Stok Saat Ini</th>
                                    <th class="pe-4 text-end">Total Terjual</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($produkTerlaris as $produk)
                                    <tr>
                                        <td class="fw-semibold text-dark ps-4">
                                            <i class="bi bi-box-seam me-2 text-muted"></i>{{ $produk->nama }}
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border px-3 py-1 rounded-pill">
                                                {{ $produk->stok }} Unit Sisa
                                            </span>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <span class="badge bg-blue-subtle-custom px-3 py-2 rounded-pill fw-bold">
                                                <i class="bi bi-bag-check-fill me-1"></i>
                                                {{ number_format($produk->total_terjual, 0, ',', '.') }} Terjual
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3">
                                            <div class="empty-state">
                                                <i class="bi bi-inbox d-block"></i>
                                                <div class="fw-medium">Belum ada data penjualan produk terlaris</div>
                                                <div class="small mt-1">Data akan muncul setelah ada transaksi hari ini</div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pusat Pintasan --}}
        <div class="col-lg-4">
            <div class="card dashboard-card h-100 p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="icon-box-modern bg-blue-subtle-custom" style="width:42px;height:42px;font-size:1.1rem;">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark fs-6">Pusat Pintasan Kasir</h5>
                        <span class="text-muted small">Menu navigasi praktis harian</span>
                    </div>
                </div>

                <div class="d-flex flex-column gap-2 my-2">
                    <a href="{{ route('penjualan.index') }}" class="action-tile">
                        <i class="bi bi-plus-circle-fill text-primary fs-5"></i>
                        <span>Buat Transaksi Baru</span>
                    </a>
                    <a href="{{ route('produk.index') }}" class="action-tile">
                        <i class="bi bi-box-seam-fill text-warning fs-5"></i>
                        <span>Tambah Stok / Produk</span>
                    </a>
                </div>

                <div class="pt-3 border-top mt-auto">
                    <div class="p-3 rounded-3 bg-light border mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="text-muted small">Petugas Kasir:</span>
                            <span class="fw-bold small text-dark">{{ auth()->user()->name ?? 'Kasir' }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-muted small">Status Peran:</span>
                            <span class="badge bg-primary-subtle text-primary fw-semibold text-capitalize">
                                @if(is_object(auth()->user()->role ?? null))
                                    {{ optional(auth()->user()->role)->name ?? 'Petugas' }}
                                @else
                                    {{ auth()->user()->role ?? 'Petugas' }}
                                @endif
                            </span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between">
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1.5 fw-semibold">
                            <i class="bi bi-circle-fill me-1" style="font-size:0.5rem;"></i> Sistem Siap
                        </span>
                        <span class="text-muted small">
                            <i class="bi bi-shield-check text-primary me-1"></i> POS Online
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== STATUS INVENTARIS ===================== --}}
    <div class="d-flex align-items-center mb-3">
        <div class="icon-box-modern bg-warning-subtle text-warning me-3">
            <i class="bi bi-box-seam-fill"></i>
        </div>
        <div>
            <h4 class="section-title mb-0 fs-5">Status Inventaris</h4>
            <span class="text-muted small">Pantau ketersediaan produk di gudang</span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- Stok Menipis --}}
        <div class="col-lg-6">
            <div class="card dashboard-card h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex align-items-center justify-content-between">
                    <span class="fw-bold text-warning d-flex align-items-center gap-2 fs-6">
                        <i class="bi bi-exclamation-triangle-fill"></i> Stok Menipis
                    </span>
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-1">
                        {{ is_countable($produkStokRendah) ? count($produkStokRendah) : 0 }} Produk
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4" style="width:60px;">#</th>
                                    <th>Produk</th>
                                    <th class="pe-4 text-end">Sisa Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($produkStokRendah as $produk)
                                    <tr>
                                        <td class="ps-4 text-muted small fw-semibold">{{ $loop->iteration }}</td>
                                        <td class="fw-semibold text-dark">{{ $produk->nama }}</td>
                                        <td class="pe-4 text-end">
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-1 fw-bold">
                                                {{ $produk->stok }} Unit
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3">
                                            <div class="empty-state">
                                                <i class="bi bi-check-circle-fill text-success d-block"></i>
                                                <div class="fw-medium">Stok barang masih dalam batas aman</div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stok Habis --}}
        <div class="col-lg-6">
            <div class="card dashboard-card h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex align-items-center justify-content-between">
                    <span class="fw-bold text-danger d-flex align-items-center gap-2 fs-6">
                        <i class="bi bi-x-circle-fill"></i> Stok Habis
                    </span>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">
                        {{ is_countable($produkStokHabis) ? count($produkStokHabis) : 0 }} Produk
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4" style="width:60px;">#</th>
                                    <th>Produk</th>
                                    <th class="pe-4 text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($produkStokHabis as $produk)
                                    <tr>
                                        <td class="ps-4 text-muted small fw-semibold">{{ $loop->iteration }}</td>
                                        <td class="fw-semibold text-dark">{{ $produk->nama }}</td>
                                        <td class="pe-4 text-end">
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold">
                                                Habis (0)
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3">
                                            <div class="empty-state">
                                                <i class="bi bi-emoji-smile-fill text-primary d-block"></i>
                                                <div class="fw-medium">Tidak ada stok produk yang habis</div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Live Clock --}}
<script>
    function updateClock() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const s = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('liveClock').textContent = `${h}:${m}:${s} WIB`;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

@endsection