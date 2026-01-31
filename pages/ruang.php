<?php
// Mulai session untuk mengecek apakah admin sudah login
session_start();
require_once "../config/koneksi.php";

// 1. KEAMANAN: Cek apakah session login ada. Jika tidak, tendang ke login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login_admin") {
    header("location:../login.php?pesan=belum_login");
    exit;
}

/* ================= LOGIKA BACKEND ================= */
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_ruang']);
    $kapasitas = mysqli_real_escape_string($koneksi, $_POST['kapasitas']);
    mysqli_query($koneksi, "INSERT INTO ruang (nama_ruang, kapasitas) VALUES ('$nama', '$kapasitas')");
    header("Location: ruang.php");
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_ruang']);
    $kapasitas = mysqli_real_escape_string($koneksi, $_POST['kapasitas']);
    mysqli_query($koneksi, "UPDATE ruang SET nama_ruang='$nama', kapasitas='$kapasitas' WHERE id_ruang='$id'");
    header("Location: ruang.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id_hapus = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $cek = mysqli_query($koneksi, "SELECT * FROM jadwal_kuliah WHERE id_ruang='$id_hapus'");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Gagal! Ruangan masih digunakan dalam jadwal.'); window.location='ruang.php';</script>";
    } else {
        mysqli_query($koneksi, "DELETE FROM ruang WHERE id_ruang='$id_hapus'");
        header("Location: ruang.php");
        exit;
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $id_edit = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $edit = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM ruang WHERE id_ruang='$id_edit'"));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Ruang</title>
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
        .btn-indigo {
            background: linear-gradient(45deg, #6610f2, #520dc2);
            border: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-indigo:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 16, 242, 0.4);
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
        .badge-kapasitas {
            background: linear-gradient(45deg, #48cae4, #023e8a) !important;
            color: white;
        }
        .animate-fade-in {
            animation: fadeIn 1s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .text-center h3 {
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body>
<div class="container py-5 animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-center"><i class="fas fa-door-open me-2"></i>Data Ruangan</h3>
            <p class="text-white-50 small text-center">Kelola informasi gedung dan kapasitas kelas</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header border-0 rounded-top">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i><?= $edit ? 'Edit Ruang' : 'Tambah Ruang' ?></h5>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <input type="hidden" name="id" value="<?= $edit['id_ruang'] ?? '' ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fas fa-building me-1"></i>Nama Ruangan</label>
                            <input type="text" name="nama_ruang" class="form-control" 
                                   placeholder="Contoh: R. Laboratorium 1" 
                                   value="<?= $edit['nama_ruang'] ?? '' ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold"><i class="fas fa-users me-1"></i>Kapasitas (Orang)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-users"></i></span>
                                <input type="number" name="kapasitas" class="form-control" 
                                       placeholder="0" value="<?= $edit['kapasitas'] ?? '' ?>" required>
                            </div>
                        </div>

                        <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>" 
                                class="btn <?= $edit ? 'btn-warning' : 'btn-indigo' ?> w-100 py-2 fw-bold">
                            <i class="fas fa-save me-1"></i><?= $edit ? 'Perbarui Data' : 'Simpan Ruangan' ?>
                        </button>
                        
                        <?php if($edit): ?>
                            <a href="ruang.php" class="btn btn-light w-100 mt-2 text-muted small"><i class="fas fa-times me-1"></i>Batal Edit</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4 py-3" width="10%"><i class="fas fa-hashtag"></i> No</th>
                                    <th py-3><i class="fas fa-building"></i> Nama Ruangan</th>
                                    <th py-3><i class="fas fa-users"></i> Kapasitas</th>
                                    <th class="text-center py-3" width="20%"><i class="fas fa-cogs"></i> Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $q = mysqli_query($koneksi, "SELECT * FROM ruang ORDER BY nama_ruang ASC");
                                if (mysqli_num_rows($q) == 0) {
                                    echo "<tr><td colspan='4' class='text-center py-5 text-muted'>Data ruangan masih kosong.</td></tr>";
                                }
                                while($d = mysqli_fetch_array($q)){
                                ?>
                                <tr>
                                    <td class="ps-4 text-muted fw-bold"><i class="fas fa-circle me-2"></i><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><i class="fas fa-door-open me-2"></i><?= $d['nama_ruang'] ?></div>
                                    </td>
                                    <td>
                                        <span class="badge badge-kapasitas rounded-pill px-3">
                                            <i class="fas fa-users me-1"></i><?= $d['kapasitas'] ?> Kursi
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="?edit=<?= $d['id_ruang'] ?>" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?hapus=<?= $d['id_ruang'] ?>" 
                                           onclick="return confirm('Hapus ruangan ini?')" 
                                           class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>