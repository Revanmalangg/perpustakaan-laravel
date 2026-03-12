<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --brand: #2563eb; --surface: #f8fafc; }
    body { background-color: var(--surface); font-family: 'Inter', sans-serif; color: #334155; }

    /* Modern Card & Shadow */
    .card-modern { border: none; border-radius: 24px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04); background: white; }
    
    /* Input & Label Precision */
    .label-minimal { font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.6rem; display: block; }
    .form-control, .form-select { 
        border-radius: 12px; padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; 
        font-size: 0.95rem; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); 
    }
    .form-control:focus, .form-select:focus { 
        border-color: var(--brand); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); outline: none; 
    }

    /* Action Buttons */
    .btn-save { background: var(--brand); border: none; border-radius: 12px; font-weight: 700; padding: 0.8rem 2rem; transition: 0.3s; }
    .btn-save:hover { transform: translateY(-2px); box-shadow: 0 10px 15px rgba(37, 99, 235, 0.2); }
    .btn-cancel { border-radius: 12px; font-weight: 600; padding: 0.8rem 1.5rem; color: #64748b; background: #f1f5f9; border: none; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="mb-4">
                <a href="{{ route('buku.index') }}" class="text-decoration-none text-muted small fw-bold">
                    <i class="fas fa-chevron-left me-1"></i> Kembali ke Koleksi
                </a>
            </div>

            <div class="card-modern">
                <div class="card-body p-4 p-sm-5">
                    <header class="mb-5 border-bottom pb-4">
                        <h4 class="fw-bold text-dark mb-1">
                            <i class="fas fa-plus-circle text-primary me-2"></i>Tambah Koleksi Buku
                        </h4>
                        <p class="text-muted small mb-0">Lengkapi detail informasi buku di bawah ini.</p>
                    </header>

                    <form action="{{ route('buku.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="label-minimal">Judul Buku</label>
                                <input type="text" name="Judul" class="form-control" placeholder="Contoh: Laskar Pelangi" required>
                            </div>

                            <div class="col-md-6">
                                <label class="label-minimal">Nama Penulis</label>
                                <input type="text" name="Penulis" class="form-control" placeholder="Nama pengarang" required>
                            </div>

                            <div class="col-md-6">
                                <label class="label-minimal">Penerbit</label>
                                <input type="text" name="Penerbit" class="form-control" placeholder="Nama perusahaan" required>
                            </div>

                            <div class="col-md-6">
                                <label class="label-minimal">Tahun Terbit</label>
                                <input type="number" name="TahunTerbit" class="form-control" placeholder="2024" required>
                            </div>

                            <div class="col-12">
                                <label class="label-minimal">Kategori Buku</label>
                                <select name="KategoriID" class="form-select" required>
                                    <option value="" selected disabled>Pilih salah satu kategori...</option>
                                    @foreach($kategori as $k)
                                        <option value="{{ $k->KategoriID }}">{{ $k->NamaKategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-center">
                            <a href="{{ route('buku.index') }}" class="btn btn-cancel">Batal</a>
                            <button type="submit" class="btn btn-save btn-primary shadow-sm">
                                Simpan Koleksi <i class="fas fa-check-circle ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <footer class="text-center mt-5">
                <p class="text-muted small opacity-50">&copy; 2026 UKK RPL SMKN 11 Malang</p>
            </footer>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>