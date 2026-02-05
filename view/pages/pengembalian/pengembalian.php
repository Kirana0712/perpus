<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan - Peminjaman Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border-radius: 15px; }
        .btn-primary { background-color: #4e73df; border: none; }
        .table thead { font-size: 0.8rem; }
        .italic { font-style: italic; }
    </style>
</head>
<body>

<div class="container py-5">
    <h3 class="mb-4 fw-bold text-dark"><i class="bi bi-book-half text-primary me-2"></i>Sistem Peminjaman</h3>
    
    <div class="row g-4">
        <div class="col-lg-5"> 
            <div class="card shadow-sm p-4 border-0">
                <h5 class="fw-bold mb-3">Input Transaksi</h5>
                <form id="formPinjam">
                    <div class="mb-3">
                        <label for="searchAnggota" class="form-label fw-bold">Nama Anggota</label>
                        <div class="input-group shadow-sm">
                            <input type="text" class="form-control border-end-0" id="searchAnggota" placeholder="Masukkan nama atau ID...">
                            <button class="btn btn-outline-primary border-start-0" type="button" onclick="cariData('anggota')">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="searchBuku" class="form-label fw-bold">Nama Buku</label>
                        <div class="input-group shadow-sm">
                            <input type="text" class="form-control border-end-0" id="searchBuku" placeholder="Judul buku atau ISBN...">
                            <button class="btn btn-outline-primary border-start-0" type="button" onclick="cariData('buku')">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted d-block small fw-bold">TANGGAL PINJAM</label>
                            <input type="date" id="inputTanggal" name="tanggal" class="form-control shadow-sm">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted d-block small fw-bold">DURASI (HARI)</label>
                            <input type="number" name="durasi" class="form-control shadow-sm" placeholder="Contoh: 7">
                        </div>
                    </div>
                    
                    <hr>
                    <button type="submit" class="btn btn-success w-100 fw-bold py-2 shadow-sm">
                        <i class="bi bi-check-circle me-1"></i> Simpan Pinjaman
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-journal-text text-primary me-2"></i>Data Peminjaman Aktif
                    </h5>
                    <div class="badge bg-primary-subtle text-primary px-3 rounded-pill">Total: 2 Transaksi</div>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr class="text-muted small uppercase">
                                    <th class="ps-4 py-3">Status & Peminjam</th>
                                    <th>Informasi