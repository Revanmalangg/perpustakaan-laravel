<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ulasan - Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; border: none; }
        .table thead { background-color: #0d6efd; color: white; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Ulasan Buku</h2>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary shadow-sm"> Kembali ke Daftar Buku</a>
    </div>

    <div class="card shadow">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Komentar</th>
                            <th class="text-center">Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ulasan as $key => $u)
                        <tr>
                            <td class="ps-3">{{ $key + 1 }}</td>
                            <td class="fw-semibold">{{ $u->user->NamaLengkap }}</td>
                            <td><span class="badge bg-info text-dark">{{ $u->buku->Judul }}</span></td>
                            <td>"{{ $u->Ulasan }}"</td>
                            <td class="text-center">
                                <span class="text-warning fw-bold">★ {{ $u->Rating }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada ulasan untuk saat ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>