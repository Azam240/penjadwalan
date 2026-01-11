<?php
require_once "../config/koneksi.php";

// Ambil data untuk filter
$filter_hari     = $_GET['hari'] ?? '';
$filter_kelas    = $_GET['kelas'] ?? '';
$filter_semester = $_GET['semester'] ?? ''; // Menambahkan variabel semester yang sebelumnya terlewat

// Query Dasar
$sql = "SELECT j.*, m.nama_matkul, d.nama_dosen, k.nama_kelas, k.semester, r.nama_ruang, h.nama_hari
        FROM jadwal_kuliah j
        JOIN mata_kuliah m ON j.id_matkul = m.id_matkul
        JOIN dosen d ON j.id_dosen = d.id_dosen
        JOIN kelas k ON j.id_kelas = k.id_kelas
        JOIN ruang r ON j.id_ruang = r.id_ruang
        JOIN hari h ON j.id_hari = h.id_hari";

// Tambahkan Filter jika dipilih
$conditions = [];
if ($filter_hari)     $conditions[] = "j.id_hari = '$filter_hari'";
if ($filter_kelas)    $conditions[] = "j.id_kelas = '$filter_kelas'";
if ($filter_semester) $conditions[] = "k.semester = '$filter_semester'"; // Menambahkan filter semester ke query

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY h.id_hari ASC, j.jam_mulai ASC"; // Mengurutkan berdasarkan ID Hari agar Senin muncul pertama
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Perkuliahan - Public View</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .navbar { background: #1a237e !important; }
        .hero-section { background: #1a237e; color: white; padding: 40px 0; border-radius: 0 0 30px 30px; }
        .card-jadwal { border: none; border-radius: 15px; transition: 0.3s; }
        .card-jadwal:hover { transform: scale(1.02); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .badge-time { background: #e8eaf6; color: #1a237e; font-weight: 600; border: 1px solid #c5cae9; }
        .sticky-filter { position: sticky; top: 20px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark shadow-sm">
    <div class="container">
        <a href="../index.php" class="btn btn-outline-light btn-sm rounded-pill">
            <i class="fa fa-home me-1"></i> Beranda
        </a>
        
        <span class="navbar-brand mb-0 h1"><i class="fa fa-graduation-cap me-2"></i> Portal Akademik</span>
        
        <a href="dashboard.php" class="btn btn-light btn-sm rounded-pill text-primary fw-bold">
            Login Admin
        </a>
    </div>
</nav>

<div class="hero-section shadow-sm mb-4">
    <div class="container text-center">
        <h2 class="fw-bold">Jadwal Perkuliahan</h2>
        <p class="opacity-75">Silahkan cek jadwal mata kuliah berdasarkan hari dan kelas anda.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card card-jadwal shadow-sm sticky-filter">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="fa fa-filter me-2 text-primary"></i> Filter Jadwal</h6>
                    <form method="GET" action="">
                        <div class="mb-3">
                            <label class="small text-muted">Pilih Hari</label>
                            <select name="hari" class="form-select form-select-sm">
                                <option value="">Semua Hari</option>
                                <?php
                                $h_query = mysqli_query($koneksi, "SELECT * FROM hari ORDER BY id_hari ASC");
                                while($h = mysqli_fetch_array($h_query)) {
                                    $sel = ($filter_hari == $h['id_hari']) ? 'selected' : '';
                                    echo "<option value='$h[id_hari]' $sel>$h[nama_hari]</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted">Pilih Kelas</label>
                            <select name="kelas" class="form-select form-select-sm">
                                <option value="">Semua Kelas</option>
                                <?php
                                // Mengambil data unik dari master kelas agar filter bersih
                                $k_query = mysqli_query($koneksi, "SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC");
                                while($k = mysqli_fetch_array($k_query)) {
                                    $sel = ($filter_kelas == $k['id_kelas']) ? 'selected' : '';
                                    echo "<option value='$k[id_kelas]' $sel>$k[nama_kelas]</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted fw-bold">Filter Semester</label>
                            <select name="semester" class="form-select form-select-sm shadow-sm">
                                <option value="">Semua Semester</option>
                                <?php
                                // Ambil daftar semester unik dari tabel kelas
                                $s_query = mysqli_query($koneksi, "SELECT DISTINCT semester FROM kelas ORDER BY semester ASC");
                                while($s = mysqli_fetch_array($s_query)) {
                                    $sel = ($filter_semester == $s['semester']) ? 'selected' : '';
                                    echo "<option value='$s[semester]' $sel>Semester $s[semester]</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Terapkan Filter</button>
                        <a href="view_jadwal.php" class="btn btn-link btn-sm w-100 mt-2 text-decoration-none text-muted">Reset</a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <?php if(mysqli_num_rows($query) > 0): ?>
                <div class="row g-3">
                    <?php while($d = mysqli_fetch_array($query)): ?>
                        <div class="col-md-6">
                            <div class="card card-jadwal shadow-sm h-100 border-0">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="badge bg-primary px-3 rounded-pill shadow-sm">
                                            <i class="fa fa-calendar-day me-1"></i> <?= $d['nama_hari'] ?>
                                        </span>
                                        <span class="badge bg-warning text-dark px-3 rounded-pill shadow-sm">
                                            <strong>Semester <?= $d['semester'] ?></strong>
                                        </span>
                                    </div>
                                    
                                    <h5 class="fw-bold text-dark mb-1 text-uppercase" style="letter-spacing: 0.5px;">
                                        <?= $d['nama_matkul'] ?>
                                    </h5>
                                    
                                    <p class="text-muted small mb-3">
                                        <i class="fa fa-user-tie me-2 text-secondary"></i><?= $d['nama_dosen'] ?>
                                    </p>
                                    
                                    <div class="row g-0 pt-3 border-top mt-2">
                                        <div class="col-4 border-end text-center">
                                            <div class="small text-muted">Waktu</div>
                                            <div class="fw-bold text-primary small">
                                                <i class="fa fa-clock me-1"></i><?= substr($d['jam_mulai'], 0, 5) ?>
                                            </div>
                                        </div>
                                        <div class="col-4 border-end text-center">
                                            <div class="small text-muted">Ruang</div>
                                            <div class="fw-bold text-danger small">
                                                <i class="fa fa-map-marker-alt me-1"></i><?= $d['nama_ruang'] ?>
                                            </div>
                                        </div>
                                        <div class="col-4 text-center">
                                            <div class="small text-muted">Kelas</div>
                                            <div class="fw-bold text-success small">
                                                <i class="fa fa-users me-1"></i><?= $d['nama_kelas'] ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="card card-jadwal shadow-sm p-5 text-center">
                    <i class="fa fa-calendar-times fa-4x text-light mb-3"></i>
                    <h5 class="text-muted">Tidak ada jadwal kuliah yang ditemukan.</h5>
                    <p class="small text-muted">Silahkan pilih kriteria filter yang lain.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<footer class="text-center py-4 text-muted border-top bg-white">
    <small>&copy; <?= date('Y') ?> Sistem Informasi Akademik. Seluruh Hak Cipta Dilindungi.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>