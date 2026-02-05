<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan - Riwayat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border-radius: 15px; border: none; }
        .table thead { font-size: 0.8rem; background-color: #f8f9fc; }
        .nav-link-custom { color: #6e707e; text-decoration: none; font-weight: 600; }
        .nav-link-custom:hover { color: #4e73df; }
        .status-pill { font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.75rem; border-radius: 50px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#"><i class="bi bi-book-half me-2"></i>LibAdmin</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="#"><i class="bi bi-plus-circle me-1"></i> Peminjaman Baru</a>
            <a class="nav-link active" href="#"><i class="bi bi-clock-history me-1"></i> Riwayat</a>
        </div>
    </div>
</nav>

<div class="container py-2">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Riwayat Transaksi</h3>
        <button class="btn btn-outline-primary btn-sm" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </button>
    </div>

    <div class="card shadow-sm mb-4 p-3">
        <form class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold">DARI TANGGAL</label>
                <input type="date" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">SAMPAI TANGGAL</label>
                <input type="date" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">STATUS</label>
                <select class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="Selesai">Selesai (Tepat Waktu)</option>
                    <option value="Terlambat">Selesai (Terlambat)</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-primary btn-sm w-100 fw-bold">
                    <i class="bi bi-filter me-1"></i> Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <div class="card shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted uppercase">
                    <tr>
                        <th class="ps-4">ID Transaksi</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam / Kembali</th>
                        <th>Status</th>
                        <th class="text-center">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4 fw-bold text-primary small">#TRX-99201</td>
                        <td>
                            <div class="fw-bold mb-0">Budi Setiadi</div>
                            <div class="text-muted small">ID: AGT-202344</div>
                        </td>
                        <td>
                            <div class="fw-semibold">The Lean Startup</div>
                            <div class="text-muted small italic">Eric Ries</div>
                        </td>
                        <td>
                            <div class="small">P: 01 Jan 2026</div>
                            <div class="small text-success fw-bold">K: 08 Jan 2026</div>
                        </td>
                        <td>
                            <span class="status-pill bg-success-subtle text-success">
                                <i class="bi bi-check-all me-1"></i>Selesai
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-light btn-sm rounded-circle shadow-sm">
                                <i class="bi bi-eye text-primary"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="ps-4 fw-bold text-primary small">#TRX-99188</td>
                        <td>
                            <div class="fw-bold mb-0">Siti Aminah</div>
                            <div class="text-muted small">ID: AGT-202350</div>
                        </td>
                        <td>
                            <div class="fw-semibold">Harry Potter</div>
                            <div class="text-muted small italic">J.K. Rowling</div>
                        </td>
                        <td>
                            <div class="small">P: 20 Des 2025</div>
                            <div class="small text-danger fw-bold">K: 05 Jan 2026</div>
                        </td>
                        <td>
                            <span class="status-pill bg-warning-subtle text-dark">
                                <i class="bi bi-exclamation-circle me-1"></i>Selesai (Terlambat)
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-light btn-sm rounded-circle shadow-sm">
                                <i class="bi bi-eye text-primary"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white py-3">
            <nav aria-label="Page navigation">
                <ul class="pagination pagination-sm mb-0 justify-content-center">
                    <li class="page-item disabled"><a class="page-link" href="#">Sebelumnya</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">Berikutnya</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>