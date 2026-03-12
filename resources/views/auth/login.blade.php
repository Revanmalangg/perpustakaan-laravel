<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --accent: #2563eb; --bg: #f8fafc; }
    body { background: var(--bg); font-family: 'Inter', sans-serif; min-height: 100vh; display: grid; place-items: center; }
    
    /* Precision Elements */
    .card { border: none; border-radius: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.08); }
    .form-control { 
        border-radius: 12px; padding: 0.8rem 1rem; border: 1.5px solid #e2e8f0; 
        transition: 0.2s; font-size: 0.95rem; 
    }
    .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 4px rgba(37,99,235,0.1); }
    
    /* Optimized Utility */
    .label-minimal { font-size: 0.75rem; font-weight: 700; color: #64748b; letter-spacing: 0.05em; }
    .btn-primary-modern { 
        background: var(--accent); border: none; border-radius: 12px; padding: 0.8rem;
        font-weight: 700; transition: 0.3s; 
    }
    .btn-primary-modern:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 10px 15px rgba(37,99,235,0.2); }
    
    .icon-circle { 
        width: 60px; height: 60px; background: rgba(37,99,235,0.1); 
        color: var(--accent); border-radius: 18px; margin: 0 auto 1.5rem;
        display: flex; align-items: center; justify-content: center;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-9 col-md-7 col-lg-4">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold m-0"><i class="fas fa-book-reader text-primary me-2"></i>Perpus<span class="text-primary">Digital</span></h4>
            </div>
            
            <div class="card p-2">
                <div class="card-body p-4 p-sm-5">
                    <header class="text-center mb-5">
                        <div class="icon-circle">
                            <i class="fas fa-fingerprint fa-2x"></i>
                        </div>
                        <h4 class="fw-bold">Selamat Datang</h4>
                        <p class="text-muted small">Akses akun petugas Anda</p>
                    </header>

                    @if(session('success'))
                        <div class="alert alert-success border-0 small text-center rounded-3 mb-4">{{ session('success') }}</div>
                    @endif

                    @if($errors->has('loginError'))
                        <div class="alert alert-danger border-0 small text-center rounded-3 mb-4">{{ $errors->first('loginError') }}</div>
                    @endif

                    <form action="/login" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="label-minimal text-uppercase mb-2 d-block">Username</label>
                            <input type="text" name="Username" class="form-control" placeholder="ID Pengguna" required autofocus>
                        </div>
                        
                        <div class="mb-5">
                            <label class="label-minimal text-uppercase mb-2 d-block">Password</label>
                            <input type="password" name="Password" class="form-control" placeholder="••••••••" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary-modern btn-primary w-100 mb-4">
                            Masuk Sekarang <i class="fas fa-arrow-right ms-2 small"></i>
                        </button>
                    </form>
                    
                    <footer class="text-center">
                        <p class="small text-muted mb-0">Belum memiliki akses? 
                            <a href="/register" class="text-primary fw-bold text-decoration-none ms-1">Buat Akun</a>
                        </p>
                    </footer>
                </div>
            </div>
            
            <footer class="text-center mt-5">
                <p class="text-muted small opacity-75">
                    &copy; 2026 UKK RPL &bull; SMKN 11 Malang
                </p>
            </footer>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>