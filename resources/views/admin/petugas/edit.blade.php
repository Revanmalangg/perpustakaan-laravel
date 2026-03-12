<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --accent-color: #ffc107; --bg-soft: #f9fafb; }
    body { background-color: var(--bg-soft); font-family: 'Inter', sans-serif; color: #1f2937; }
    
    /* Card Polish */
    .card { border-radius: 20px; border: 1px solid rgba(0,0,0,0.03); box-shadow: 0 10px 40px rgba(0,0,0,0.04); }
    
    /* Seamless Input Precision */
    .form-label { font-size: 0.85rem; font-weight: 600; color: #4b5563; margin-bottom: 0.6rem; }
    
    .input-group { border-radius: 12px; overflow: hidden; border: 1.5px solid #e5e7eb; transition: 0.2s; background: white; }
    .input-group:focus-within { border-color: var(--accent-color); box-shadow: 0 0 0 4px rgba(255,193,7,0.15); }
    
    .input-group-text { background-color: transparent; border: none; color: #9ca3af; padding-left: 1.25rem; }
    .form-control, .form-select { border: none !important; padding: 0.75rem 1rem; font-size: 0.95rem; }
    .form-control:focus, .form-select:focus { box-shadow: none; }
    
    /* Button & Action */
    .btn-update { background-color: var(--accent-color); border: none; border-radius: 12px; padding: 0.8rem; transition: 0.3s; }
    .btn-update:hover { background-color: #eab308; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(234,179,8,0.3); }
    
    .icon-badge { width: 54px; height: 54px; display: flex; align-items: center; justify-content: center; border-radius: 14px; background: rgba(255,193,7,0.1); color: var(--accent-color); }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="text-center mb-4">
                <h4 class="fw-bold"><i class="fas fa-book-reader text-warning me-2"></i>Perpus <span class="text-warning">Digital</span></h4>
            </div>
            
            <div class="card">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex align-items-center mb-5">
                        <div class="icon-badge me-3">
                            <i class="fas fa-user-gear fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Edit Petugas</h5>
                            <p class="text-muted small mb-0">Perbarui kredensial akun staf</p>
                        </div>
                    </div>

                    <form action="{{ route('petugas.update', $petugas->UserID) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-at small"></i></span>
                                <input type="text" name="Username" class="form-control" value="{{ $petugas->Username }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope small"></i></span>
                                <input type="email" name="Email" class="form-control" value="{{ $petugas->Email }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-card-clip small"></i></span>
                                <input type="text" name="NamaLengkap" class="form-control" value="{{ $petugas->NamaLengkap }}" required>
                            </div>
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="mb-4">
                            <label class="form-label">Password Baru <span class="text-muted fw-normal font-monospace">(Opsional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-key small"></i></span>
                                <input type="password" name="Password" class="form-control" placeholder="Biarkan kosong jika tetap">
                            </div>
                            <div class="form-text text-muted small mt-2 px-1">
                                <i class="fas fa-info-circle me-1"></i> Minimal 4 karakter jika diubah.
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="form-label">Level Akses</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user-shield small"></i></span>
                                <select name="role" class="form-select" required>
                                    <option value="petugas" {{ $petugas->role == 'petugas' ? 'selected' : '' }}>Petugas Perpustakaan</option>
                                    <option value="administrator" {{ $petugas->role == 'administrator' ? 'selected' : '' }}>Administrator Utama</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-update fw-bold shadow-sm">
                                <i class="fas fa-check-circle me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('petugas.index') }}" class="btn btn-link text-muted text-decoration-none small py-0">
                                Batal dan Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <div class="badge rounded-pill bg-white text-muted shadow-sm px-3 py-2 fw-normal border">
                    <span class="text-warning fw-bold">ID #{{ $petugas->UserID }}</span> &bull; 
                    Dibuat: {{ $petugas->created_at->format('d/m/Y') }}
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>