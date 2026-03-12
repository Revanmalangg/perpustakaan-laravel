<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --accent: #10b981; --bg-body: #f8fafc; }
    body { background: var(--bg-body); font-family: 'Inter', sans-serif; color: #1e293b; min-height: 100vh; display: grid; place-items: center; }
    
    /* Precision Elements */
    .card-modern { border: none; border-radius: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); background: white; }
    .form-control { 
        border-radius: 12px; padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; 
        font-size: 0.95rem; transition: 0.2s; 
    }
    .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 4px rgba(16,185,129,0.1); }
    
    /* Minimalist Utility */
    .label-minimal { font-size: 0.75rem; font-weight: 700; color: #64748b; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 0.6rem; display: block; }
    .btn-register-modern { 
        background: var(--accent); border: none; border-radius: 12px; padding: 0.8rem;
        font-weight: 700; color: white; transition: 0.3s;
    }
    .btn-register-modern:hover { background: #059669; transform: translateY(-2px); box-shadow: 0 10px 15px rgba(16,185,129,0.2); color: white; }
    
    .brand-box { width: 50px; height: 50px; background: rgba(16,185,129,0.1); color: var(--accent); border-radius: 14px; margin: 0 auto 1rem; display: grid; place-items: center; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-9 col-md-8 col-lg-5">
            
            <header class="text-center mb-5">
                <div class="brand-box">
                    <i class="fas fa-book-open fa-lg"></i>
                </div>
                <h3 class="fw-bold mb-1">Daftar Akun</h3>
                <p class="text-muted small">Bergabung dengan ekosistem Perpus Digital</p>
            </header>

            <div class="card-modern">
                <div class="card-body p-4 p-sm-5">
                    <form action="/register" method="POST">
                        @csrf
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="label-minimal">Username</label>
                                <input type="text" name="Username" class="form-control" placeholder="revan123" required>
                            </div>
                            <div class="col-md-6">
                                <label class="label-minimal">Email</label>
                                <input type="email" name="Email" class="form-control" placeholder="nama@email.com" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="label-minimal">Password</label>
                            <input type="password" name="Password" class="form-control" placeholder="••••••••" required>
                            <div class="form-text text-muted" style="font-size: 0.65rem;">Gunakan kombinasi huruf dan angka.</div>
                        </div>

                        <div class="mb-4">
                            <label class="label-minimal">Nama Lengkap</label>
                            <input type="text" name="NamaLengkap" class="form-control" placeholder="Sesuai identitas asli" required>
                        </div>

                        <div class="mb-5">
                            <label class="label-minimal">Alamat Lengkap</label>
                            <textarea name="Alamat" class="form-control" rows="3" placeholder="Jl. Raya Sukun, Malang" required style="border-radius: 16px;"></textarea>
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-register-modern">
                                Buat Akun Baru <i class="fas fa-arrow-right ms-2 small"></i>
                            </button>
                            <p class="small text-muted text-center mb-0">Sudah memiliki akun? 
                                <a href="/login" class="text-success fw-bold text-decoration-none">Masuk di sini</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
            
            <footer class="text-center mt-5">
                <p class="text-muted small opacity-75">
                    &copy; 2026 Perpus Digital &bull; SMK Negeri 11 Malang
                </p>
            </footer>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>