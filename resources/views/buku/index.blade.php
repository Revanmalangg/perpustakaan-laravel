<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --brand: #2563eb; --surface: #f8fafc; }
    body { background-color: var(--surface); font-family: 'Inter', sans-serif; color: #334155; }

    /* Modern Layout Components */
    .nav-glass { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-bottom: 1px solid #e2e8f0; }
    
    .card-main { border: none; border-radius: 24px; background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden; }
    
    /* Table Precision */
    .table thead th { 
        font-size: 0.7rem; font-weight: 800; letter-spacing: 0.05em; 
        color: #64748b; padding: 1.5rem 1rem; border: none; background: #f8fafc;
    }
    
    .btn-circle { 
        width: 38px; height: 38px; display: inline-flex; align-items: center; 
        justify-content: center; border-radius: 12px; transition: 0.2s; border: none;
    }
    .btn-circle:hover { transform: translateY(-3px); filter: brightness(95%); }

    /* Modal Styling */
    .modal-modern { border: none; border-radius: 28px; padding: 10px; }
    .form-modern { border-radius: 14px; padding: 0.75rem 1rem; border: 2px solid #f1f5f9; transition: 0.2s; }
    .form-modern:focus { border-color: var(--brand); box-shadow: none; }
</style>

<nav class="navbar navbar-expand-lg nav-glass sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark" href="{{ route('dashboard') }}">
            <span class="text-primary"><i class="fas fa-book-open me-2"></i></span>Perpus Digital
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm px-4 rounded-pill border fw-bold text-muted">
            <i class="fas fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">
    <div class="row align-items-center mb-5 g-4">
        <div class="col-md">
            <h2 class="fw-bold text-dark mb-1">Koleksi Buku</h2>
            <p class="text-muted mb-0 small">Temukan bacaan favorit dan bagikan ulasan Anda.</p>
        </div>
        <div class="col-md-auto">
            @if(auth()->user()->role != 'peminjam')
                <a href="{{ route('buku.create') }}" class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm">
                    <i class="fas fa-plus me-2"></i> Tambah Koleksi
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 py-3 px-4 mb-4 fade show d-flex align-items-center" role="alert">
            <i class="fas fa-check-circle me-3"></i>
            <div class="fw-medium small">{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card card-main">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-uppercase">
                        <th class="ps-4">Informasi Buku</th>
                        <th>Penerbit</th>
                        <th class="text-center">Tahun</th>
                        <th class="text-center">Rating</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @foreach($buku as $b)
                    <tr>
                        <td class="ps-4 py-4">
                            <div class="fw-bold text-dark">{{ $b->Judul }}</div>
                            <div class="small text-muted"><i class="fas fa-pen-nib me-2 opacity-50"></i>{{ $b->Penulis }}</div>
                        </td>
                        <td><span class="text-secondary small fw-medium">{{ $b->Penerbit }}</span></td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-3 fw-bold">{{ $b->TahunTerbit }}</span>
                        </td>
                        <td class="text-center">
                            <div class="text-warning fw-bold small">
                                <i class="fas fa-star me-1"></i>
                                {{ number_format($b->ulasan()->avg('Rating'), 1) ?? '0.0' }}
                            </div>
                        </td>
                        <td class="text-center pe-4">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn-circle bg-info bg-opacity-10 text-info" data-bs-toggle="modal" data-bs-target="#modalLihatUlasan{{ $b->BukuID }}" title="Ulasan">
                                    <i class="fas fa-eye"></i>
                                </button>

                                @if(auth()->user()->role == 'peminjam')
                                    <form action="{{ route('peminjam.store', $b->BukuID) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-circle bg-success bg-opacity-10 text-success" title="Pinjam">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('koleksi.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="BukuID" value="{{ $b->BukuID }}">
                                        <button type="submit" class="btn-circle bg-danger bg-opacity-10 text-danger" title="Favorit">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                    </form>

                                    <button class="btn-circle bg-primary bg-opacity-10 text-primary" data-bs-toggle="modal" data-bs-target="#modalTambahUlasan{{ $b->BukuID }}" title="Ulas">
                                        <i class="fas fa-comment-alt"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalLihatUlasan{{ $b->BukuID }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content modal-modern">
                                <div class="modal-header border-0 pb-0">
                                    <h5 class="fw-bold mb-0">Ulasan Pembaca</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body py-4">
                                    <div class="mb-4">
                                        <h6 class="fw-bold text-primary mb-1">{{ $b->Judul }}</h6>
                                        <p class="small text-muted mb-0">Karya {{ $b->Penulis }}</p>
                                    </div>
                                    @forelse($b->ulasan as $u)
                                        <div class="p-3 bg-light rounded-4 mb-3">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-bold small">{{ $u->user->NamaLengkap ?? 'Anonim' }}</span>
                                                <div class="text-warning small">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="fas fa-star {{ $i <= $u->Rating ? '' : 'text-muted opacity-25' }}"></i>
                                                    @endfor
                                                </div>
                                            </div>
                                            <p class="mb-0 small text-secondary italic">"{{ $u->Ulasan }}"</p>
                                        </div>
                                    @empty
                                        <div class="text-center py-4 text-muted small opacity-50">
                                            <i class="fas fa-comment-slash fa-2x mb-2"></i>
                                            <p>Belum ada ulasan untuk buku ini.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="modalTambahUlasan{{ $b->BukuID }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content modal-modern">
                                <form action="{{ route('ulasan.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="BukuID" value="{{ $b->BukuID }}">
                                    <div class="modal-header border-0">
                                        <h5 class="fw-bold mb-0">Beri Ulasan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Pilih Rating</label>
                                            <select name="Rating" class="form-select form-modern fw-medium" required>
                                                <option value="5">5 - Sempurna</option>
                                                <option value="4">4 - Bagus</option>
                                                <option value="3" selected>3 - Cukup</option>
                                                <option value="2">2 - Kurang</option>
                                                <option value="1">1 - Buruk</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Pendapat Anda</label>
                                            <textarea name="Ulasan" class="form-control form-modern" rows="4" required placeholder="Apa yang Anda pikirkan tentang buku ini?"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-sm">Kirim Ulasan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>