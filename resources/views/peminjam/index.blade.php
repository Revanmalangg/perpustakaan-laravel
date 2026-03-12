<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --primary: #2563eb; --surface: #f8fafc; }
    body { background-color: var(--surface); font-family: 'Inter', sans-serif; color: #334155; }

    /* UI Precision & Golden Ratio */
    .navbar { border-bottom: 1px solid #e2e8f0; }
    .card-custom { border: none; border-radius: 20px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); overflow: hidden; }
    .card-book:hover { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1) !important; }
    
    .book-thumb { background: #f1f5f9; padding: 3rem 0; color: #94a3b8; transition: 0.3s; }
    .card-book:hover .book-thumb { background: #e2e8f0; color: var(--primary); }

    .btn-modern { border-radius: 12px; font-weight: 700; padding: 0.6rem 1.2rem; transition: 0.2s; border: none; }
    .btn-pinjam { background: var(--primary); color: white; font-size: 0.85rem; }
    .btn-pinjam:hover { background: #1d4ed8; transform: scale(1.02); }

    .section-indicator { width: 4px; height: 24px; background: var(--primary); border-radius: 10px; margin-right: 12px; }
    
    .table-container { border-radius: 20px; background: white; border: 1px solid #f1f5f9; overflow: hidden; }
    .table thead { background: #f8fafc; border-bottom: 2px solid #f1f5f9; }
</style>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/dashboard">
            <span class="text-primary"><i class="fas fa-book-open me-2"></i></span>Perpus Digital
        </a>
        <div class="d-flex align-items-center gap-3">
            <a href="/dashboard" class="text-decoration-none text-muted small fw-bold">Dashboard</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill fw-bold" onclick="return confirm('Keluar sekarang?')">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="d-flex align-items-center mb-4">
        <div class="section-indicator"></div>
        <div>
            <h4 class="fw-bold mb-0">Katalog Buku</h4>
            <p class="text-muted small mb-0">Jelajahi ilmu pengetahuan terbaru.</p>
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

    <div class="row g-4 mb-5">
        @foreach($buku as $b)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100 card-custom card-book shadow-sm">
                <div class="book-thumb text-center">
                    <i class="fas fa-book fa-3x opacity-50"></i>
                </div>
                <div class="card-body p-3">
                    <h6 class="fw-bold text-dark text-truncate mb-1">{{ $b->Judul }}</h6>
                    <p class="text-muted mb-3" style="font-size: 0.75rem;">{{ $b->Penulis }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-light text-secondary border-0 px-2 py-1">{{ $b->TahunTerbit }}</span>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 px-3 pb-3">
                    <form action="{{ route('peminjam.store', $b->BukuID) }}" method="POST">
                        @csrf
                        <input type="hidden" name="BukuID" value="{{ $b->BukuID }}">
                        <button type="submit" class="btn-modern btn-pinjam w-100" onclick="return confirm('Konfirmasi peminjaman buku?')">
                            Pinjam Buku
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="py-4"></div>

    <div class="d-flex align-items-center mb-4">
        <div class="section-indicator bg-warning"></div>
        <div>
            <h4 class="fw-bold mb-0">Pinjaman Aktif</h4>
            <p class="text-muted small mb-0">Buku yang saat ini sedang kamu baca.</p>
        </div>
    </div>

    <div class="table-container shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th class="ps-4 py-3">Informasi Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($pinjaman as $p)
                        @if($p->StatusPeminjaman != 'Sudah Dikembalikan')
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="fw-bold text-dark">{{ $p->buku->Judul ?? 'Buku Tidak Tersedia' }}</div>
                            </td>
                            <td class="text-secondary small">
                                {{ \Carbon\Carbon::parse($p->TanggalPeminjaman)->translatedFormat('d F Y') }}
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-bold" style="font-size: 0.75rem;">
                                    <i class="fas fa-clock me-1"></i> Sedang Dipinjam
                                </span>
                            </td>
                        </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5">
                                <div class="opacity-25 mb-3"><i class="fas fa-inbox fa-3x"></i></div>
                                <p class="text-muted small">Belum ada peminjaman aktif.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer class="py-5 text-center text-muted small opacity-50">
    &copy; 2026 E-Library System &bull; SMKN 11 Malang
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>