<?php
require_once "../config/koneksi.php";

$filter_hari  = $_GET['hari'] ?? '';
$filter_kelas = $_GET['kelas'] ?? '';
$filter_dosen = $_GET['dosen'] ?? '';

$sql = "SELECT j.*, m.nama_matkul, d.nama_dosen, 
               k.nama_kelas, k.semester, k.prodi,
               r.nama_ruang, h.nama_hari
        FROM jadwal_kuliah j
        JOIN mata_kuliah m ON j.id_matkul = m.id_matkul
        JOIN dosen d ON j.id_dosen = d.id_dosen
        JOIN kelas k ON j.id_kelas = k.id_kelas
        JOIN ruang r ON j.id_ruang = r.id_ruang
        JOIN hari h ON j.id_hari = h.id_hari";

$conditions = [];
if ($filter_hari)  $conditions[] = "j.id_hari = '$filter_hari'";
if ($filter_kelas) $conditions[] = "j.id_kelas = '$filter_kelas'";
if ($filter_dosen) $conditions[] = "j.id_dosen = '$filter_dosen'";

if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY h.id_hari ASC, j.jam_mulai ASC";
$query = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Jadwal Kuliah - SISKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --accent: #ffca28;
            --bg-body: #f8faff;
        }

        body { 
            background-color: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #2b2d42;
        }

        /* Hero Header */
        .hero-section {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            padding: 60px 0 100px;
            color: white;
            clip-path: ellipse(150% 100% at 50% 0%);
            margin-bottom: -60px;
        }

        /* Navbar & Logo Styling */
        .navbar-brand { letter-spacing: -1.5px; }
        .logo-box {
            width: 45px; 
            height: 45px; 
            background: white; 
            color: var(--primary); 
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            animation: bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes bounceIn {
            from { opacity: 0; transform: scale(0.3); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Navigasi Card Style */
        .nav-switch-card {
            border: none;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-top: -30px;
            position: relative;
            z-index: 10;
        }

        .filter-card {
            border: none;
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .schedule-card {
            border: none;
            border-radius: 24px;
            background: #ffffff;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .schedule-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(67, 97, 238, 0.15);
        }

        .day-indicator {
            position: absolute;
            top: 0; left: 0; width: 6px; height: 100%;
            background: var(--primary);
        }

        .time-pill {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            padding: 6px 16px;
            border-radius: 100px;
            font-weight: 800;
            font-size: 0.85rem;
        }

        .room-box {
            background: #f1f5f9;
            border-radius: 16px;
            padding: 12px;
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: 14px;
            padding: 12px;
            font-weight: 700;
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);
        }

        .btn-admin-hover:hover {
            background: transparent !important;
            color: white !important;
            border: 1px solid white;
            transform: scale(1.05);
            transition: 0.3s;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-card { animation: fadeInUp 0.5s ease backwards; }
    </style>
</head>

<body>

<div class="hero-section">
    <nav class="navbar navbar-expand-lg navbar-dark container">
        <div class="d-flex align-items-center">
            <div class="logo-box me-3">
                <i class="fa fa-graduation-cap fa-lg"></i>
            </div>
            <div>
                <a class="navbar-brand fw-800 fs-3 m-0 p-0" href="#">
                    SIS<span style="color: var(--accent);">KAD</span>
                </a>
                <p class="m-0 text-white opacity-75 fw-bold" style="font-size: 0.6rem; letter-spacing: 2px; text-transform: uppercase; line-height: 1;">
                    Portal Akademik Digital
                </p>
            </div>
        </div>
        <div class="ms-auto">
            <a href="../login.php" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm btn-admin-hover">
                <i class="fa fa-lock me-2"></i>Admin Area
            </a>
        </div>
    </nav>
    <div class="container mt-4 text-center">
        <h1 class="fw-800 display-5">Jadwal Kuliah Mahasiswa</h1>
        <p class="opacity-75">Temukan jadwal mata kuliah, dosen, dan ruanganmu di sini</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="nav-switch-card p-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <div class="ps-md-3">
                        <span class="badge bg-primary mb-1">Mode Tampilan</span>
                        <h6 class="fw-bold m-0 text-dark">Pilih cara kamu melihat jadwal:</h6>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="view_jadwal.php" class="btn btn-primary px-4 shadow-sm">
                            <i class="fa fa-th-large me-2"></i>Mode Kartu
                        </a>
                        <a href="jadwal_mingguan.php" class="btn btn-outline-primary px-4 border-2 rounded-4 fw-bold">
                            <i class="fa fa-calendar-alt me-2"></i>Tampilan Mingguan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 mb-5">
            <div class="filter-card p-4">
                <h5 class="fw-bold mb-4 text-dark d-flex align-items-center">
                    <span class="bg-primary p-2 rounded-3 me-2"><i class="fa fa-filter text-white fa-xs"></i></span>
                    Filter Data
                </h5>
                <form method="get">
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-2">Pilih Hari</label>
                        <select name="hari" class="form-select border-0 bg-light py-2 rounded-3">
                            <option value="">Semua Hari</option>
                            <?php
                            $q=mysqli_query($koneksi,"SELECT * FROM hari ORDER BY id_hari");
                            while($d=mysqli_fetch_array($q)){
                                $sel=($filter_hari==$d['id_hari'])?'selected':'';
                                echo "<option value='$d[id_hari]' $sel>$d[nama_hari]</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-2">Pilih Program Studi</label>
                        <select name="kelas" class="form-select border-0 bg-light py-2 rounded-3">
                            <option value="">Semua Kelas</option>
                            <?php
                            $q=mysqli_query($koneksi,"SELECT * FROM kelas ORDER BY prodi, semester");
                            while($d=mysqli_fetch_array($q)){
                                $label="$d[prodi] - S$d[semester] ($d[nama_kelas])";
                                $sel=($filter_kelas==$d['id_kelas'])?'selected':'';
                                echo "<option value='$d[id_kelas]' $sel>$label</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold text-muted mb-2">Nama Dosen</label>
                        <select name="dosen" class="form-select border-0 bg-light py-2 rounded-3">
                            <option value="">Semua Dosen</option>
                            <?php
                            $q=mysqli_query($koneksi,"SELECT * FROM dosen ORDER BY nama_dosen");
                            while($d=mysqli_fetch_array($q)){
                                $sel=($filter_dosen==$d['id_dosen'])?'selected':'';
                                echo "<option value='$d[id_dosen]' $sel>$d[nama_dosen]</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-2">Cari Jadwal</button>
                    <a href="view_jadwal.php" class="btn btn-outline-secondary btn-sm w-100 border-0">Reset Filter</a>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="row g-4">
                <?php 
                $delay = 0;
                if(mysqli_num_rows($query)>0): 
                    while($d=mysqli_fetch_array($query)): 
                    $delay += 0.05;
                ?>
                <div class="col-md-6 animate-card" style="animation-delay: <?= $delay ?>s">
                    <div class="schedule-card h-100 shadow-sm">
                        <div class="day-indicator"></div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge bg-soft-primary text-primary px-3 py-2 rounded-pill small fw-bold" style="background: rgba(67, 97, 238, 0.1);">
                                        <?= $d['prodi'] ?> • S<?= $d['semester'] ?>
                                    </span>
                                </div>
                                <div class="time-pill">
                                    <i class="fa fa-clock me-1"></i> <?= substr($d['jam_mulai'],0,5) ?>
                                </div>
                            </div>

                            <h5 class="fw-800 text-dark mb-1 lh-base"><?= $d['nama_matkul'] ?></h5>
                            <div class="d-flex align-items-center mb-4 text-muted">
                                <i class="fa fa-user-circle me-2 opacity-50"></i>
                                <span class="small fw-semibold"><?= $d['nama_dosen'] ?></span>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="room-box text-center">
                                        <div class="small text-muted mb-1" style="font-size: 0.6rem; letter-spacing: 1px;">HARI</div>
                                        <div class="fw-bold text-dark small"><?= $d['nama_hari'] ?></div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="room-box text-center">
                                        <div class="small text-muted mb-1" style="font-size: 0.6rem; letter-spacing: 1px;">RUANGAN</div>
                                        <div class="fw-bold text-dark small"><?= $d['nama_ruang'] ?></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="small fw-bold text-muted"><i class="fa fa-users me-1"></i> <?= $d['nama_kelas'] ?></span>
                                <span class="small text-muted" style="font-size: 0.7rem;">Selesai: <?= substr($d['jam_selesai'],0,5) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; else: ?>
                <div class="col-12 text-center py-5">
                    <img src="https://illustrations.popsy.co/blue/searching-for-a-solution.svg" alt="Not Found" style="width: 180px;" class="mb-4">
                    <h4 class="fw-bold">Jadwal Tidak Ditemukan</h4>
                    <p class="text-muted">Coba gunakan filter lain atau reset pencarian.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<footer class="mt-5 py-4 text-center text-muted small border-top bg-white">
    &copy; 2024 SISKAD - Sistem Informasi Jadwal Kuliah Digital
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>