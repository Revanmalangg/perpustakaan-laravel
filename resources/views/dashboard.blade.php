<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --brand-blue: #2563eb; --bg-main: #f8fafc; }
    body { background-color: var(--bg-main); font-family: 'Inter', sans-serif; color: #334155; }

    /* Precision UI & Card Styling */
    .card-modern { 
        border: none; border-radius: 24px; background: white; 
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .card-modern:hover { 
        transform: translateY(-10px); 
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
    }

    /* Icon Logic */
    .icon-container {
        width: 64px; height: 64px; border-radius: 18px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1.5rem; font-size: 1.5rem;
    }

    /* Welcome Banner */
    .hero-banner {
        background: white; border-radius: 24px; padding: 2.5rem;
        border: 1px solid #f1f5f9; margin-bottom: 3rem;
    }

    /* Button Consistency (Golden Ratio) */
    .btn-action { 
        border-radius: 14px; font-weight: 700; padding: 0.8rem; 
        font-size: 0.85rem; border: none; transition: 0.3s;
    }
    .btn-action:hover { opacity: 0.9; transform: scale(1.02); }

    .nav-custom { background: white; border-bottom: 1px solid #e2e8f0; }
</style>

<nav class="navbar navbar-expand-lg nav-custom sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark" href="#">
            <span class="text-primary"><i class="fas fa-book-reader me-2"></i></span>Perpus Digital
        </a>
        <form action="/logout" method="POST" class="ms-auto">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm px-4 rounded-pill fw-bold" onclick="return confirm('Keluar dari sistem?')">
                <i class="fas fa-power-off me-1"></i> Keluar
            </button>
        </form>
    </div>
</nav>

<div class="container py-5">
    <div class="hero-banner d-flex flex-column flex-md-row align-items-center justify-content-between shadow-sm">
        <div class="text-center text-md-start mb-3 mb-md-0">
            <h2 class="fw-bold text-dark mb-1">Selamat Datang, {{ auth()->user()->NamaLengkap }}!</h2>
            <p class="text-muted mb-0">Kelola aktivitas perpustakaan Anda dalam satu dasbor efisien.</p>
        </div>
        <div>
            <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill fw-bold border border-primary border-opacity-10">
                <i class="fas fa-user-shield me-2"></i>{{ strtoupper(auth()->user()->role) }}
            </span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-6 col-md-4">
            <div class="card card-modern h-100 shadow-sm p-4">
                <div class="card-body d-flex flex-column text-center p-0">
                    <div class="icon-container bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-book"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Katalog Buku</h5>
                    <p class="text-muted small mb-4 flex-grow-1">Jelajahi koleksi buku dan ulasan terbaru.</p>
                    <a href="{{ route('buku.index') }}" class="btn-action btn-primary w-100 text-decoration-none">Buka Katalog</a>
                </div>
            </div>
        </div>

        @if(auth()->user()->role == 'peminjam')
        <div class="col-6 col-md-4">
            <div class="card card-modern h-100 shadow-sm p-4 text-center">
                <div class="icon-container bg-info bg-opacity-10 text-info">
                    <i class="fas fa-history"></i>
                </div>
                <h5 class="fw-bold mb-2">Pinjaman Saya</h5>
                <p class="text-muted small mb-4">Pantau buku yang sedang Anda pinjam saat ini.</p>
                <a href="{{ route('peminjam.pinjaman') }}" class="btn-action bg-info text-white w-100 text-decoration-none">Riwayat</a>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="card card-modern h-100 shadow-sm p-4 text-center">
                <div class="icon-container bg-danger bg-opacity-10 text-danger">
                    <i class="fas fa-heart"></i>
                </div>
                <h5 class="fw-bold mb-2">Koleksi Saya</h5>
                <p class="text-muted small mb-4">Daftar buku favorit yang ingin dibaca nanti.</p>
                <a href="{{ route('koleksi.index') }}" class="btn-action bg-danger text-white w-100 text-decoration-none">Buka Koleksi</a>
            </div>
        </div>
        @endif

        @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
        <div class="col-6 col-md-4">
            <div class="card card-modern h-100 shadow-sm p-4 text-center">
                <div class="icon-container bg-success bg-opacity-10 text-success">
                    <i class="fas fa-layer-group"></i>
                </div>
                <h5 class="fw-bold mb-2">Kategori Buku</h5>
                <p class="text-muted small mb-4">Organisir klasifikasi buku di perpustakaan.</p>
                <a href="{{ route('kategori.index') }}" class="btn-action bg-success text-white w-100 text-decoration-none">Kelola</a>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="card card-modern h-100 shadow-sm p-4 text-center">
                <div class="icon-container bg-secondary bg-opacity-10 text-secondary">
                    <i class="fas fa-print"></i>
                </div>
                <h5 class="fw-bold mb-2">Laporan Data</h5>
                <p class="text-muted small mb-4">Cetak dan pantau laporan transaksi pinjaman.</p>
                <a href="{{ route('laporan.generate') }}" class="btn-action bg-secondary text-white w-100 text-decoration-none">Laporan</a>
            </div>
        </div>
        @endif

        @if(auth()->user()->role == 'administrator')
        <div class="col-6 col-md-4">
            <div class="card card-modern h-100 shadow-sm p-4 text-center">
                <div class="icon-container bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-user-cog"></i>
                </div>
                <h5 class="fw-bold mb-2">Kelola User</h5>
                <p class="text-muted small mb-4">Registrasi petugas baru dan atur akses akun.</p>
                <a href="{{ route('petugas.index') }}" class="btn-action bg-warning text-dark w-100 text-decoration-none">Kelola Akun</a>
            </div>
        </div>
        @endif
    </div>
</div>

<footer class="text-center py-5 text-muted small opacity-50">
    &copy; 2026 E-Library System &bull; SMKN 11 Malang
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>