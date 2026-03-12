<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --bg-soft: #f9fafb; --text-main: #111827; }
    body { background-color: var(--bg-soft); font-family: 'Inter', sans-serif; color: var(--text-main); }
    
    .card { border-radius: 12px; border: 1px solid rgba(0,0,0,0.05); }
    .table thead th { background-color: #fcfcfd; letter-spacing: 0.025em; border-bottom: 1px solid #f1f3f5; }
    .table tbody td { padding-top: 1rem; padding-bottom: 1rem; }
    
    .form-control { border-radius: 8px; padding: 0.6rem 1rem; border: 1px solid #d1d5db; transition: 0.2s; }
    .form-control:focus { border-color: #0d6efd; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1); }
    
    .btn { border-radius: 8px; font-weight: 600; transition: 0.2s; }
    .btn-primary { background-color: #2563eb; border: none; }
    .btn-primary:hover { background-color: #1d4ed8; transform: translateY(-1px); }
    
    .btn-action { 
        width: 36px; height: 36px; 
        display: inline-flex; align-items: center; justify-content: center; 
        border-radius: 8px; border: none;
    }
    
    .container { max-width: 1000px; }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="/dashboard">
            <i class="fas fa-book-bookmark me-2 text-primary"></i>Perpus Digital
        </a>
        <a href="/dashboard" class="btn btn-outline-light btn-sm px-3 rounded-3">
            <i class="fas fa-chevron-left me-1 small"></i> Dashboard
        </a>
    </div>
</nav>

<div class="container">
    <div class="row align-items-end mb-4">
        <div class="col">
            <h4 class="fw-bold mb-1">Kategori Buku</h4>
            <p class="text-muted small mb-0">Atur klasifikasi buku untuk mempermudah pencarian.</p>
        </div>
        <div class="col-auto">
            <button type="button" class="btn btn-primary px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus me-2 small"></i>Tambah Kategori
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4 py-3" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-3 fa-lg text-success"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4 py-3 text-center" style="width: 70px;">#</th>
                        <th>Nama Kategori</th>
                        <th class="text-end pe-4" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($kategori as $index => $k)
                    <tr>
                        <td class="ps-4 text-center text-muted fw-medium">{{ $index + 1 }}</td>
                        <td class="fw-semibold text-dark">{{ $k->NamaKategori }}</td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <form action="{{ route('kategori.destroy', $k->KategoriID) }}" method="POST" class="m-0">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-action" onclick="return confirm('Hapus kategori ini?')" title="Hapus">
                                        <i class="fas fa-trash-can small"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="60" class="opacity-25 mb-3" alt="Empty">
                            <p class="text-muted mb-0">Belum ada data kategori tersedia.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Tambah Kategori Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Nama Kategori</label>
                        <input type="text" name="NamaKategori" class="form-control" placeholder="Contoh: Teknologi, Fiksi" required autofocus>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>