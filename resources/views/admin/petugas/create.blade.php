<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --primary-color: #2563eb; }
    body { background-color: #f9fafb; font-family: 'Inter', sans-serif; color: #1f2937; }
    
    /* Card & Shadow */
    .card { border-radius: 16px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
    
    /* Input Precision */
    .form-label { font-size: 0.85rem; font-weight: 600; color: #4b5563; margin-bottom: 0.5rem; }
    
    /* Seamless Input Group */
    .input-group { border-radius: 10px; overflow: hidden; transition: all 0.2s; border: 1px solid #d1d5db; background: white; }
    .input-group:focus-within { border-color: var(--primary-color); ring: 3px rgba(37, 99, 235, 0.1); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
    
    .input-group-text { background-color: transparent; border: none; color: #9ca3af; padding-left: 1rem; }
    .form-control, .form-select { border: none !important; padding: 0.65rem 0.75rem; font-size: 0.95rem; }
    .form-control:focus, .form-select:focus { box-shadow: none; }
    
    /* Button Style */
    .btn-primary { background-color: var(--primary-color); border: none; border-radius: 10px; transition: all 0.3s; }
    .btn-primary:hover { background-color: #1d4ed8; transform: translateY(-1px); }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-white shadow-sm rounded-circle mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-book-reader fa-lg text-primary"></i>
                </div>
                <h4 class="fw-bold m-0">Perpus <span class="text-primary">Digital</span></h4>
                <p class="text-muted small">Sistem Manajemen Perpustakaan</p>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4 p-lg-5">
                    <div class="mb-4">
                        <h5 class="fw-bold mb-1">
                            {{ isset($petugas) ? 'Update Petugas' : 'Tambah Petugas' }}
                        </h5>
                        <p class="text-muted small">Lengkapi informasi akun di bawah ini.</p>
                    </div>

                    <form action="{{ isset($petugas) ? route('petugas.update', $petugas->UserID) : route('petugas.store') }}" method="POST">
                        @csrf
                        @if(isset($petugas)) @method('PUT') @endif

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-at small"></i></span>
                                <input type="text" name="Username" class="form-control" placeholder="username" value="{{ $petugas->Username ?? old('Username') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Aktif</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope small"></i></span>
                                <input type="email" name="Email" class="form-control" placeholder="email@contoh.com" value="{{ $petugas->Email ?? old('Email') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-badge small"></i></span>
                                <input type="text" name="NamaLengkap" class="form-control" placeholder="Nama asli sesuai identitas" value="{{ $petugas->NamaLengkap ?? old('NamaLengkap') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password {{ isset($petugas) ? '(Opsional)' : '' }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-key small"></i></span>
                                <input type="password" name="Password" class="form-control" placeholder="{{ isset($petugas) ? 'Isi jika ingin ganti' : 'Min. 4 karakter' }}" {{ isset($petugas) ? '' : 'required' }}>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Tipe Akun</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user-shield small"></i></span>
                                <select name="role" class="form-select text-muted" required>
                                    <option value="petugas" {{ (isset($petugas) && $petugas->role == 'petugas') ? 'selected' : '' }}>Petugas</option>
                                    <option value="administrator" {{ (isset($petugas) && $petugas->role == 'administrator') ? 'selected' : '' }}>Administrator</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-primary py-2 fw-bold shadow-sm">
                                {{ isset($petugas) ? 'Simpan Perubahan' : 'Daftarkan Sekarang' }}
                            </button>
                            <a href="{{ route('petugas.index') }}" class="btn btn-link text-muted text-decoration-none small py-0">
                                <i class="fas fa-chevron-left me-1 small"></i> Kembali ke Daftar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <p class="text-center mt-4 text-muted small">&copy; 2026 Perpus Digital Team</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>