<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --brand: #2563eb; --surface: #f8fafc; }
    body { background-color: var(--surface); font-family: 'Inter', sans-serif; color: #334155; }

    /* Precision UI & Layout */
    .nav-blur { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(8px); border-bottom: 1px solid #e2e8f0; }
    
    .card-table { border: none; border-radius: 24px; background: white; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02), 0 2px 4px -1px rgba(0,0,0,0.02); overflow: hidden; }
    
    /* Modern Icon Shape */
    .icon-box { 
        width: 48px; height: 48px; background: #eff6ff; color: var(--brand); 
        border-radius: 14px; display: flex; align-items: center; justify-content: center; 
    }

    /* Table & Badges Precision */
    .table thead { background: #f8fafc; border-bottom: 2px solid #f1f5f9; }
    .table th { font-size: 0.7rem; font-weight: 800; letter-spacing: 0.05em; color: #64748b; padding: 1.25rem 1rem; }
    
    .badge-status { 
        padding: 0.5rem 1rem; border-radius: 10px; font-weight: 700; font-size: 0.75rem; border: none;
    }
    .status-done { background: #dcfce7; color: #166534; }
    .status-pending { background: #fef3c7; color: #92400e; }

    .btn-pill { border-radius: 12px; font-weight: 700; padding: 0.75rem 1.5rem; transition: 0.3s; }
</style>

<nav class="navbar navbar-expand-lg nav-blur sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark" href="/dashboard">
            <span class="text-primary"><i class="fas fa-history me-2"></i></span>Log Aktivitas
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="/dashboard" class="text-decoration-none text-muted small fw-bold me-3">Dashboard</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-light btn-sm rounded-pill px-3 border" onclick="return confirm('Keluar?')">
                    <i class="fas fa-power-off text-danger"></i>
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row align-items-center mb-5 g-4">
        <div class="col-md">
            <div class="d-flex align-items-center">
                <div class="icon-box me-3">
                    <i class="fas fa-clock-rotate-left"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-dark mb-0">Riwayat Pinjaman</h3>
                    <p class="text-muted small mb-0">Lacak semua aktivitas peminjaman buku Anda.</p>
                </div>
            </div>
        </div>
        <div class="col-md-auto">
            <a href="/pinjam-buku" class="btn btn-primary btn-pill shadow-sm">
                <i class="fas fa-plus me-2"></i>Pinjam Buku Baru
            </a>
        </div>
    </div>

    <div class="card card-table shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-uppercase">
                        <th class="ps-4">Informasi Buku</th>
                        <th>Waktu Pinjam</th>
                        <th>Waktu Kembali</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($pinjaman as $p)
                    <tr>
                        <td class="ps-4 py-4">
                            <div class="d-flex align-items-center">
                                <div class="p-2 bg-light rounded-3 me-3 text-secondary">
                                    <i class="fas fa-book-bookmark"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark mb-0">{{ $p->buku->Judul ?? 'Buku Tidak Ditemukan' }}</div>
                                    <div class="text-muted small">{{ $p->buku->Penulis ?? 'Anonim' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small fw-medium text-dark">
                            {{ \Carbon\Carbon::parse($p->TanggalPeminjaman)->translatedFormat('d F Y') }}
                        </td>
                        <td class="small text-secondary">
                            @if($p->TanggalPengembalian)
                                {{ \Carbon\Carbon::parse($p->TanggalPengembalian)->translatedFormat('d F Y') }}
                            @else
                                <span class="text-muted opacity-50 small italic">Belum kembali</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($p->StatusPeminjaman == 'Sudah Dikembalikan')
                                <span class="badge badge-status status-done">
                                    <i class="fas fa-check-circle me-1"></i> Berhasil
                                </span>
                            @else
                                <span class="badge badge-status status-pending">
                                    <i class="fas fa-hourglass-half me-1"></i> Aktif
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <div class="py-5">
                                <i class="fas fa-database fa-3x mb-3 opacity-10"></i>
                                <h6 class="text-muted fw-normal">Belum ada riwayat peminjaman ditemukan.</h6>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <footer class="mt-5 text-center">
        <p class="text-muted small opacity-50">&copy; 2026 Muhammad Revan &bull; SMKN 11 Malang</p>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>