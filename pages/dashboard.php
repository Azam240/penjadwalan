<?php
// Mulai session untuk mengecek apakah admin sudah login
session_start();
require_once "../config/koneksi.php";

// 1. KEAMANAN: Cek apakah session login ada. Jika tidak, tendang ke login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login_admin") {
    header("location:../login.php?pesan=belum_login");
    exit;
}

// 2. QUERY RINGKASAN DATA: Menghitung total data di setiap tabel
$count_dosen  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM dosen"));
$count_matkul = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM mata_kuliah"));
$count_jadwal = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM jadwal_kuliah"));
$count_ruang  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM ruang"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Penjadwalan Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            display: flex;
            min-height: 100vh;
        }
        /* Sidebar Styles */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #1a237e 0%, #3949ab 100%);
            color: white;
            position: fixed;
            padding-top: 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar-brand {
            padding: 20px;
            font-size: 1.2rem;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 15px 25px;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            color: white;
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        .nav-link.active {
            color: white;
            background: #3949ab;
            border-left: 4px solid #fff;
        }
        /* Main Content */
        .main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 40px;
        }
        .stat-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .stat-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }
        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }
        .icon-box:hover {
            transform: scale(1.1);
        }
        .animate-fade-in {
            animation: fadeIn 1s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card-info {
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .btn-primary {
            background: linear-gradient(45deg, #1a237e, #3949ab);
            border: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 35, 126, 0.4);
        }
        .btn-outline-primary {
            border-color: #1a237e;
            color: #1a237e;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-outline-primary:hover {
            background-color: #1a237e;
            color: white;
        }
    </style>
</head>
<body>

    <div class="sidebar shadow">
        <div class="sidebar-brand">
            <i class="fa fa-university me-2"></i> SISKAD
        </div>
        <nav class="nav flex-column mt-4">
            <a class="nav-link active" href="dashboard.php"><i class="fa fa-home me-3"></i> Dashboard</a>
            <a class="nav-link" href="dosen.php"><i class="fa fa-user-tie me-3"></i> Data Dosen</a>
            <a class="nav-link" href="matkul.php"><i class="fa fa-book me-3"></i> Mata Kuliah</a>
            <a class="nav-link" href="kelas.php"><i class="fa fa-layer-group me-3"></i> Data Kelas</a>
            <a class="nav-link" href="ruang.php"><i class="fa fa-door-open me-3"></i> Data Ruangan</a>
            <a class="nav-link" href="hari.php"><i class="fa fa-calendar-day me-3"></i> Data Hari</a>
            <div class="px-3 mt-4 mb-2 small text-uppercase" style="opacity: 0.5;">Utilitas</div>
            <a class="nav-link" href="jadwal.php"><i class="fa fa-calendar-check me-3"></i> Jadwal Kuliah</a>
        </nav>
        <nav class="nav flex-column mt-4">
            <hr class="mx-3 text-white-50">
            <a class="nav-link text-warning" href="../logout.php" onclick="return confirm('Yakin ingin keluar?')">
                <i class="fa fa-sign-out-alt me-3"></i> Keluar ke Beranda
            </a>
        </nav>
    </div>

    <div class="main-content animate-fade-in">
        <header class="mb-5">
            <h2 class="fw-bold text-white"><i class="fas fa-tachometer-alt me-2"></i>Selamat Datang, <?= $_SESSION['nama'] ?></h2>
            <p class="text-white-50">Berikut ringkasan data sistem penjadwalan hari ini.</p>
        </header>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-primary text-white me-3">
                            <i class="fa fa-user-tie"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Dosen</div>
                            <h4 class="fw-bold mb-0"><?= $count_dosen ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-success text-white me-3">
                            <i class="fa fa-book"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Mata Kuliah</div>
                            <h4 class="fw-bold mb-0"><?= $count_matkul ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-warning text-white me-3">
                            <i class="fa fa-door-open"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Ruangan</div>
                            <h4 class="fw-bold mb-0"><?= $count_ruang ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-info text-white me-3">
                            <i class="fa fa-calendar-check"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Jadwal</div>
                            <h4 class="fw-bold mb-0"><?= $count_jadwal ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card card-info border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Informasi Sistem</h5>
                    <p class="text-muted">Gunakan menu di sebelah kiri untuk mengelola data master. Pastikan data <strong>Dosen, Ruangan, dan Mata Kuliah</strong> sudah terisi sebelum membuat <strong>Jadwal Kuliah</strong> agar tidak terjadi kesalahan relasi data.</p>
                    <hr>
                    <div class="d-flex gap-2">
                        <a href="jadwal.php" class="btn btn-primary px-4 shadow-sm"><i class="fas fa-plus me-1"></i>Buat Jadwal Baru</a>
                        <a href="matkul.php" class="btn btn-outline-primary px-4"><i class="fas fa-cogs me-1"></i>Kelola Matkul</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-info border-0 shadow-sm p-4 bg-dark text-white">
                    <h5 class="fw-bold mb-3"><i class="fa fa-clock me-2 text-warning"></i> Waktu Server</h5>
                    <h3 id="clock" class="fw-bold">00:00:00</h3>
                    <p class="small opacity-50 mb-0"><?= date('d F Y') ?></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock').innerText = `${hours}:${minutes}:${seconds}`;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>