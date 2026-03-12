<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --bg-body: #f9fafb; --text-main: #111827; }
    body { background-color: var(--bg-body); font-family: 'Inter', sans-serif; color: var(--text-main); }
    
    /* Navbar & Elevation */
    .navbar { border-bottom: 1px solid rgba(0,0,0,0.05); }
    
    /* Card & Table */
    .card { border-radius: 12px; border: 1px solid rgba(0,0,0,0.05); }
    .table thead th { 
        background-color: #fcfcfd; 
        text-transform: uppercase; 
        font-size: 0.7rem; 
        letter-spacing: 0.05em; 
        font-weight: 700;
        border-bottom: 1px solid #f1f3f5;
    }
    .table tbody td { padding-top: 1rem; padding-bottom: 1rem; vertical-align: middle; }
    
    /* Role Badges */
    .badge-role { 
        font-weight: 600; 
        padding: 6px 12px; 
        border-radius: 8px; 
        font-size: 0.7rem; 
    }
    
    /* Action Buttons Precision */
    .btn-action { 
        width: 34px; 
        height: 34px; 
        display: inline-flex; 
        align-items: center; 
        justify-content: center; 
        border-radius: 8px; 
        transition: 0.2s;
    }
    .btn-action:hover { transform: translateY(-1px); }
    
    /* Layout Balance */
    .container { max-width: 1100px; }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="/dashboard">
            <i class="fas fa-book-reader me-2 text-primary"></i>Perpus Digital
        </a>
        <a href="/dashboard" class="btn btn-outline-light btn-sm px-3 rounded-3">
            <i class="fas fa-chevron-left me-1 small"></i> Dashboard
        </a>
    </div>
</nav>

<div class="container mt-5">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h4 class="fw-bold mb-1">Manajemen Petugas</h4>
            <p class="text-muted small mb-0">Kelola hak akses administrator dan petugas perpustakaan.</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('petugas.create') }}" class="btn btn-primary px-4 fw-bold shadow-sm rounded-3">
                <i class="fas fa-plus-circle me-2"></i>Tambah Petugas
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4 py-3" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-3 fa-lg"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr class="text-muted">
                        <th class="ps-4 text-center" style="width: 70px;">#</th>
                        <th>User & Kredensial</th>
                        <th>Identitas Lengkap</th>
                        <th class="text-center">Role Akses</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @foreach($petugas as $index => $p)
                    <tr>
                        <td class="ps-4 text-center text-muted small fw-medium">{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $p->Username }}</div>
                            <div class="text-muted" style="font-size: 0.8rem;">{{ $p->Email }}</div>
                        </td>
                        <td class="fw-medium">{{ $p->NamaLengkap }}</td>
                        <td class="text-center">
                            @if($p->role == 'administrator')
                                <span class="badge badge-role bg-primary-subtle text-primary border border-primary-subtle">
                                    <i class="fas fa-user-shield me-1"></i> ADMIN
                                </span>
                            @else
                                <span class="badge badge-role bg-info-subtle text-info border border-info-subtle">
                                    <i class="fas fa-user me-1"></i> PETUGAS
                                </span>
                            @endif
                        </td>
                        <td class="pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('petugas.edit', $p->UserID) }}" class="btn btn-outline-warning btn-action" title="Edit Data">
                                    <i class="fas fa-pen-to-square small"></i>
                                </a>
                                
                                @if($p->UserID != auth()->user()->UserID)
                                <form action="{{ route('petugas.destroy', $p->UserID) }}" method="POST" class="m-0">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-action" onclick="return confirm('Hapus petugas ini?')" title="Hapus Data">
                                        <i class="fas fa-trash-can small"></i>
                                    </button>
                                </form>
                                @else
                                <span class="btn btn-light btn-action disabled text-muted" title="Anda sedang login">
                                    <i class="fas fa-lock small"></i>
                                </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>