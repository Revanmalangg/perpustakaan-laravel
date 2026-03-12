<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --brand: #2563eb; --surface: #f8fafc; }
    body { background-color: var(--surface); font-family: 'Inter', sans-serif; color: #334155; }

    /* Precision Card UI */
    .card-fav { border: none; border-radius: 24px; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); background: white; }
    .card-fav:hover { transform: translateY(-12px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); }

    /* Modern Icon Container */
    .icon-circle {
        width: 56px; height: 56px; background: #eff6ff; color: var(--brand);
        border-radius: 16px; display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1.5rem; font-size: 1.25rem;
    }

    /* Minimalist Buttons */
    .btn-action { border-radius: 12px; font-weight: 700; padding: 0.7rem; font-size: 0.85rem; transition: 0.3s; border: none; }
    .btn-pinjam { background: var(--brand); color: white; }
    .btn-pinjam:hover { background: #1d4ed8; opacity: 0.9; }
    .btn-remove { background: #fee2e2; color: #ef4444; margin-top: 0.5rem; }
    .btn-remove:hover { background: #fecaca; color: #dc2626; }

    .nav-blur { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border-bottom: 1px solid #e2e8f0; }
</style>

<nav class="navbar navbar-expand-lg nav-blur sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark" href="{{ route('dashboard') }}">
            <span class="text-primary"><i class="fas fa-bookmark me-2"></i></span>Koleksi Saya
        </a>
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted small fw-bold">
            <i class="fas fa-grid-2 me-1"></i> Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">
    <div class="row align-items-center mb-5 g-4">
        <div class="col-md-7">
            <h2 class="fw-bold text-dark mb-1">Buku Favorit</h2>
            <p class="text-muted mb-0 small">Kumpulan buku pilihan yang ingin Anda baca.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <a href="{{ route('buku.index') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold small">
                <i class="fas fa-plus me-2"></i>Tambah Koleksi
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 py-3 mb-5 fade show" role="alert">
            <div class="d-flex align-items-center container">
                <i class="fas fa-check-circle me-3"></i>
                <span class="small fw-medium">{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <div class="row g-4">
        @forelse($koleksi as $k)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-fav shadow-sm h-100 p-3">
                    <div class="card-body p-2 text-center">
                        <div class="icon-circle">
                            <i class="fas fa-book"></i>
                        </div>
                        
                        <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $k->buku->Judul }}</h6>
                        <p class="small text-muted mb-4">{{ $k->buku->Penulis }}</p>
                        
                        <div class="d-flex flex-column mt-auto">
                            <form action="{{ route('peminjam.store', $k->BukuID) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-action btn-pinjam w-100">
                                    <i class="fas fa-paper-plane me-1"></i> Pinjam
                                </button>
                            </form>
                            
                            <form action="{{ route('koleksi.destroy', $k->KoleksiID) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-remove w-100 btn-sm" onclick="return confirm('Hapus dari koleksi?')">
                                    <i class="fas fa-trash-alt me-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="py-5">
                    <div class="mb-4 opacity-25">
                        <i class="fas fa-folder-open fa-5x"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Koleksi masih kosong</h5>
                    <p class="text-muted small mb-4">Sepertinya Anda belum menambahkan buku favorit apapun.</p>
                    <a href="{{ route('buku.index') }}" class="btn btn-primary px-5 py-2 rounded-pill fw-bold">
                        Cari Buku Sekarang
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>

<footer class="text-center py-5 text-muted small opacity-50">
    &copy; 2026 Perpus Digital &bull; Rekayasa Perangkat Lunak SMKN 11 Malang
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>