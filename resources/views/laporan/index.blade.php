<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
    
    /* UI Card Styling */
    .card { border-radius: 12px; border: none; }
    .table thead { background-color: #f1f3f5; }
    .table-hover tbody tr:hover { background-color: #f8f9fa; }
    .badge-status { font-size: 0.75rem; padding: 6px 12px; border-radius: 6px; font-weight: 600; }
    
    /* Print Customization */
    @media print {
        .d-print-none, .btn, .navbar, .alert, .breadcrumb { display: none !important; }
        body { background-color: white; padding: 0; margin: 0; }
        .container { width: 100% !important; max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
        .card { box-shadow: none !important; border: none !important; }
        .table { width: 100% !important; border: 1px solid #000; }
        .table th, .table td { border: 1px solid #dee2e6 !important; padding: 8px !important; color: black !important; }
        .print-header { display: block !important; text-align: center; margin-bottom: 30px; }
        .badge { border: 1px solid #ccc !important; color: black !important; background: none !important; }
    }
    .print-header { display: none; }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark d-print-none py-3 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            <i class="fas fa-book-reader me-2 text-primary"></i>Perpus Digital
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm px-3 border-secondary">
            <i class="fas fa-home me-1"></i> Dashboard
        </a>
    </div>
</nav>

<div class="container mt-5">
    <div class="print-header text-center mb-4">
        <h2 class="fw-bold mb-1">LAPORAN PEMINJAMAN BUKU</h2>
        <h4 class="mb-0">Perpustakaan Digital SMKN 11 Malang</h4>
        <hr style="border: 2px solid black;">
        <p class="small text-muted">Dicetak pada: {{ date('d M Y H:i') }}</p>
    </div>

    <div class="row align-items-center mb-4 d-print-none">
        <div class="col">
            <h3 class="fw-bold text-dark mb-1">Laporan Peminjaman</h3>
            <p class="text-muted small">Kelola data transaksi dan cetak laporan resmi.</p>
        </div>
        <div class="col-auto">
            <button onclick="window.print()" class="btn btn-danger px-4 shadow-sm fw-bold">
                <i class="fas fa-file-pdf me-2"></i> Cetak Laporan
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm d-print-none mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-muted small text-uppercase">
                            <th class="ps-4 py-3 text-center" style="width: 50px;">No</th>
                            <th>Peminjam</th>
                            <th>Informasi Buku</th>
                            <th class="text-center">Tgl Pinjam</th>
                            <th class="text-center">Status</th>
                            <th class="text-center d-print-none">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($laporan as $index => $lp)
                        <tr>
                            <td class="ps-4 text-center text-muted small">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $lp->user->NamaLengkap ?? 'User dihapus' }}</td>
                            <td>
                                <div class="text-dark">{{ $lp->buku->Judul ?? 'Buku dihapus' }}</div>
                            </td>
                            <td class="text-center small">{{ \Carbon\Carbon::parse($lp->TanggalPeminjaman)->format('d/m/Y') }}</td>
                            <td class="text-center">
                                @if($lp->StatusPeminjaman == 'Sudah Dikembalikan')
                                    <span class="badge badge-status bg-success-subtle text-success border border-success-subtle">
                                        <i class="fas fa-check-circle me-1"></i> Kembali
                                    </span>
                                @else
                                    <span class="badge badge-status bg-warning-subtle text-warning border border-warning-subtle">
                                        <i class="fas fa-clock me-1 text-warning"></i> Dipinjam
                                    </span>
                                @endif
                            </td>
                            <td class="text-center d-print-none">
                                @if($lp->StatusPeminjaman == 'Dipinjam')
                                    <form action="{{ route('peminjaman.kembali', $lp->PeminjamanID) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-success btn-sm px-3 rounded-pill" onclick="return confirm('Konfirmasi pengembalian?')">
                                            Konfirmasi
                                        </button>
                                    </form>
                                @else
                                    <i class="fas fa-check-double text-muted" title="Selesai"></i>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="row mt-5 d-none d-print-flex">
        <div class="col-8"></div>
        <div class="col-4 text-center">
            <p>Malang, {{ date('d M Y') }}</p>
            <p class="mb-5">Petugas Perpustakaan,</p>
            <br><br>
            <p class="fw-bold text-decoration-underline">{{ auth()->user()->NamaLengkap }}</p>
        </div>
    </div>
</div>