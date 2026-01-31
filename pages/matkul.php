<?php
// Mulai session untuk mengecek apakah admin sudah login
session_start();
require_once "../config/koneksi.php";

// 1. KEAMANAN: Cek apakah session login ada. Jika tidak, tendang ke login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login_admin") {
    header("location:../login.php?pesan=belum_login");
    exit;
}

// PROSES SIMPAN
if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_matkul'];
    $nama = $_POST['nama_matkul'];
    $sks  = $_POST['sks'];

    mysqli_query($koneksi, "INSERT INTO mata_kuliah VALUES (NULL,'$kode','$nama','$sks')");
    header("Location: matkul.php");
}

// PROSES EDIT
if (isset($_POST['update'])) {
    $id   = $_POST['id_matkul'];
    $kode = $_POST['kode_matkul'];
    $nama = $_POST['nama_matkul'];
    $sks  = $_POST['sks'];

    mysqli_query($koneksi, "UPDATE mata_kuliah SET 
        kode_matkul='$kode',
        nama_matkul='$nama',
        sks='$sks'
        WHERE id_matkul='$id'
    ");
    header("Location: matkul.php");
}

// AMBIL DATA EDIT
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = mysqli_fetch_assoc(
        mysqli_query($koneksi, "SELECT * FROM mata_kuliah WHERE id_matkul='$id'")
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .btn-secondary {
            background: linear-gradient(45deg, #6c757d, #495057);
            border: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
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
        .text-center h2 {
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body>
<div class="container py-5 animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="fw-bold mb-4 text-center"><i class="fas fa-book me-2"></i>Data Mata Kuliah</h2>

            <div class="card mb-5">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i><?= $edit ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah Baru' ?></h5>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <input type="hidden" name="id_matkul" value="<?= $edit['id_matkul'] ?? '' ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fas fa-hashtag me-1"></i>Kode MK</label>
                            <input type="text" name="kode_matkul" class="form-control" placeholder="Contoh: MK001"
                                   value="<?= $edit['kode_matkul'] ?? '' ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fas fa-graduation-cap me-1"></i>Nama MK</label>
                            <input type="text" name="nama_matkul" class="form-control" placeholder="Contoh: Algoritma dan Pemrograman"
                                   value="<?= $edit['nama_matkul'] ?? '' ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold"><i class="fas fa-clock me-1"></i>SKS</label>
                            <input type="number" name="sks" class="form-control" placeholder="Contoh: 3"
                                   value="<?= $edit['sks'] ?? '' ?>" required>
                        </div>

                        <button class="btn btn-primary w-100 fw-bold" name="<?= $edit ? 'update' : 'simpan' ?>">
                            <i class="fas fa-save me-1"></i><?= $edit ? 'Update Data' : 'Simpan Data' ?>
                        </button>
                    </form>
                </div>
            </div>

            <div class="table-responsive bg-white rounded-3 shadow-sm p-3">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th><i class="fas fa-list-ol"></i> No</th>
                            <th><i class="fas fa-hashtag"></i> Kode</th>
                            <th><i class="fas fa-graduation-cap"></i> Nama</th>
                            <th><i class="fas fa-clock"></i> SKS</th>
                            <th class="text-center"><i class="fas fa-cogs"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $q = mysqli_query($koneksi, "SELECT * FROM mata_kuliah");
                        while ($d = mysqli_fetch_array($q)) {
                        ?>
                            <tr>
                                <td class="fw-bold"><?= $no++ ?></td>
                                <td><code class="text-dark"><i class="fas fa-tag me-2"></i><?= $d['kode_matkul'] ?></code></td>
                                <td class="fw-semibold"><i class="fas fa-book me-2"></i><?= $d['nama_matkul'] ?></td>
                                <td><span class="badge bg-info"><i class="fas fa-clock me-1"></i><?= $d['sks'] ?> SKS</span></td>
                                <td class="text-center">
                                    <a href="?edit=<?= $d['id_matkul'] ?>" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 text-center">
                <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>