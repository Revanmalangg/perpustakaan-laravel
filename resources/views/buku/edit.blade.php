<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root { --warn: #f59e0b; --bg: #f8fafc; }
    body { background-color: var(--bg); font-family: 'Inter', sans-serif; color: #1e293b; }

    /* Precision Card & UI */
    .card-edit { border: none; border-radius: 24px; background: white; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04); }
    
    .label-minimal { font-size: 0.7rem; font-weight: 800; color: #64748b; letter-spacing: 0.075em; text-transform: uppercase; margin-bottom: 0.5rem; display: block; }
    
    .form-control, .form-select { 
        border-radius: 12px; padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; 
        font-size: 0.95rem; transition: 0.2s ease-in-out; 
    }
    .form-control:focus, .form-select:focus { 
        border-color: var(--warn); box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1); outline: none; 
    }

    .btn-update-modern { 
        background: var(--warn); border: none; border-radius: 12px; padding: 0.8rem 2rem;
        font-weight: 700; color: #451a03; transition: 0.3s;
    }
    .btn-update-modern:hover { background: #d97706; transform: translateY(-2px); box-shadow: 0 10px 15px rgba(245, 158, 11, 0.2); color: #451a03; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <a href="{{ route('buku.index') }}" class="text-decoration-none text-muted small fw-bold">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
                <span class="badge bg-white text-muted border px-3 py-2 rounded-pill small">ID Buku: #{{ $buku->BukuID }}</span>
            </div>

            <div class="card-edit">
                <div class="card-body p-4 p-sm-5">
                    <header class="mb-5 border-bottom pb-4">
                        <h4 class="fw-bold mb-1"><i class="fas fa-edit text-warning me-2"></i>Edit Informasi</h4>
                        <p class="text-muted small mb-0">Perbarui data buku untuk memastikan informasi di perpustakaan tetap akurat.</p>
                    </header>

                    <form action="{{ route('buku.update', $buku->BukuID) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="label-minimal">Judul Buku</label>
                            <input type="text" name="Judul" class="form-control" value="{{ $buku->Judul }}" required>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="label-minimal">Penulis</label>
                                <input type="text" name="Penulis" class="form-control" value="{{ $buku->Penulis }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="label-minimal">Penerbit</label>
                                <input type="text" name="Penerbit" class="form-control" value="{{ $buku->Penerbit }}" required>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="label-minimal">Tahun Terbit</label>
                                <input type="number" name="TahunTerbit" class="form-control" value="{{ $buku->TahunTerbit }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="label-minimal">Kategori Buku</label>
                                <select name="KategoriID" class="form-select" required>
                                    <option value="" disabled>Pilih Kategori</option>
                                    @foreach($kategori as $k)
                                        <option value="{{ $k->KategoriID }}" {{ $buku->KategoriID == $k->KategoriID ? 'selected' : '' }}>
                                            {{ $k->NamaKategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-center">
                            <a href="{{ route('buku.index') }}" class="text-muted text-decoration-none small fw-bold">Batalkan</a>
                            <button type="submit" class="btn btn-update-modern shadow-sm">
                                Simpan Perubahan <i class="fas fa-save ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <p class="text-center mt-4 text-muted small opacity-50">
                &copy; 2026 Perpus Digital &bull; SMK Negeri 11 Malang
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>