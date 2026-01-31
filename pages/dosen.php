<?php
// Mulai session untuk mengecek apakah admin sudah login
session_start();
require_once "../config/koneksi.php";

// 1. KEAMANAN: Cek apakah session login ada. Jika tidak, tendang ke login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login_admin") {
    header("location:../login.php?pesan=belum_login");
    exit;
}

/* ================= LOGIKA BACKEND (Tetap Sama) ================= */
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_dosen']);
    $nidn = mysqli_real_escape_string($koneksi, $_POST['nidn']);
    mysqli_query($koneksi, "INSERT INTO dosen (nama_dosen, nidn) VALUES ('$nama', '$nidn')");
    header("Location: dosen.php");
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id_dosen'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_dosen']);
    $nidn = mysqli_real_escape_string($koneksi, $_POST['nidn']);
    mysqli_query($koneksi, "UPDATE dosen SET nama_dosen='$nama', nidn='$nidn' WHERE id_dosen='$id'");
    header("Location: dosen.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $cek = mysqli_query($koneksi, "SELECT * FROM jadwal_kuliah WHERE id_dosen='$_GET[hapus]'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Tidak bisa dihapus, dosen sudah memiliki jadwal'); window.location='dosen.php';</script>";
    } else {
        mysqli_query($koneksi, "DELETE FROM dosen WHERE id_dosen='$_GET[hapus]'");
        header("Location: dosen.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen - Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
        }
        .container {
            padding-top: 50px;
        }
        .card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .card-header {
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            color: white;
            border-radius: 20px 20px 0 0 !important;
            border: none;
        }
        .table thead {
            background: linear-gradient(45deg, #48cae4, #023e8a);
            color: white;
        }
        .table tbody tr:hover {
            background-color: rgba(72, 202, 228, 0.1);
            transform: scale(1.02);
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            border: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
        }
        .btn-success {
            background: linear-gradient(45deg, #4ecdc4, #44a08d);
            border: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 205, 196, 0.4);
        }
        .btn-warning {
            background: linear-gradient(45deg, #feca57, #ff9ff3);
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .btn-warning:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(254, 202, 87, 0.4);
        }
        .btn-danger {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .btn-danger:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
        }
        .btn-outline-secondary {
            border-color: #feca57;
            color: #feca57;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .btn-outline-secondary:hover {
            background-color: #feca57;
            color: white;
        }
        .form-control {
            border-radius: 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #ff6b6b;
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 107, 0.25);
        }
        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .animate-fade-in {
            animation: fadeIn 1s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .text-center h5 {
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body>

<div class="container mt-5 animate-fade-in">
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i><?= isset($_GET['edit']) ? 'Edit Dosen' : 'Tambah Dosen' ?></h5>
                </div>
                <div class="card-body">
                    <?php
                    if (isset($_GET['edit'])) {
                        $e = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM dosen WHERE id_dosen='$_GET[edit]'"));
                    ?>
                        <form method="post">
                            <input type="hidden" name="id_dosen" value="<?= $e['id_dosen'] ?>">
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-user me-1"></i>Nama Dosen</label>
                                <input name="nama_dosen" class="form-control" value="<?= $e['nama_dosen'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-id-card me-1"></i>NIDN</label>
                                <input name="nidn" class="form-control" value="<?= $e['nidn'] ?>" required>
                            </div>
                            <button name="update" class="btn btn-success w-100"><i class="fas fa-save me-1"></i>Update Data</button>
                            <a href="dosen.php" class="btn btn-light w-100 mt-2"><i class="fas fa-times me-1"></i>Batal</a>
                        </form>
                    <?php } else { ?>
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-user me-1"></i>Nama Dosen</label>
                                <input name="nama_dosen" class="form-control" placeholder="Contoh: Dr. Budi" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-id-card me-1"></i>NIDN</label>
                                <input name="nidn" class="form-control" placeholder="Nomor Induk Dosen" required>
                            </div>
                            <button name="simpan" class="btn btn-primary w-100"><i class="fas fa-plus me-1"></i>Simpan Data</button>
                        </form>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Dosen</h5>
                    <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag"></i> No</th>
                                    <th><i class="fas fa-user"></i> Nama Dosen</th>
                                    <th><i class="fas fa-id-card"></i> NIDN</th>
                                    <th class="text-center"><i class="fas fa-cogs"></i> Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $q = mysqli_query($koneksi, "SELECT * FROM dosen ORDER BY id_dosen DESC");
                                while($d = mysqli_fetch_array($q)){
                                ?>
                                <tr>
                                    <td class="fw-bold"><?= $no++ ?></td>
                                    <td><strong><i class="fas fa-user-graduate me-2"></i><?= $d['nama_dosen'] ?></strong></td>
                                    <td><code class="text-dark"><i class="fas fa-id-badge me-2"></i><?= $d['nidn'] ?></code></td>
                                    <td class="text-center">
                                        <a href="?edit=<?= $d['id_dosen'] ?>" class="btn btn-warning btn-sm text-white me-1" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?hapus=<?= $d['id_dosen'] ?>" 
                                           onclick="return confirm('Hapus dosen ini?')" 
                                           class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <div class="mt-4 text-center">
                <a href="dashboard.php" class="text-decoration-none fw-bold"><i class="bi bi-arrow-left-circle me-2"></i>KEMBALI KE DASHBOARD</a>
                 </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>