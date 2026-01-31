<?php
// Mulai session untuk mengecek apakah admin sudah login
session_start();
require_once "../config/koneksi.php";

// 1. KEAMANAN: Cek apakah session login ada. Jika tidak, tendang ke login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login_admin") {
    header("location:../login.php?pesan=belum_login");
    exit;
}

/* SIMPAN */
if (isset($_POST['simpan'])) {
    $prodi      = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $semester   = mysqli_real_escape_string($koneksi, $_POST['semester']);
    // Nama kelas dibuat otomatis dari Prodi + Semester agar konsisten
    $nama_kelas = $prodi . " - Smt " . $semester;

    mysqli_query($koneksi, "INSERT INTO kelas (nama_kelas, prodi, semester) 
                            VALUES ('$nama_kelas', '$prodi', '$semester')");
    header("Location: kelas.php");
    exit;
}

/* UPDATE */
if (isset($_POST['update'])) {
    $id         = $_POST['id'];
    $prodi      = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $semester   = mysqli_real_escape_string($koneksi, $_POST['semester']);
    $nama_kelas = $prodi . " - Smt " . $semester;

    mysqli_query($koneksi, "UPDATE kelas SET 
                            nama_kelas='$nama_kelas', 
                            prodi='$prodi', 
                            semester='$semester' 
                            WHERE id_kelas='$id'");
    header("Location: kelas.php");
    exit;
}

/* DELETE */
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $cek = mysqli_query($koneksi, "SELECT * FROM jadwal_kuliah WHERE id_kelas='$id_hapus'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Gagal! Kelas ini masih memiliki jadwal kuliah aktif.'); window.location='kelas.php';</script>";
    } else {
        mysqli_query($koneksi, "DELETE FROM kelas WHERE id_kelas='$id_hapus'");
        header("Location: kelas.php");
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kelas WHERE id_kelas='$id_edit'"));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kelas & Prodi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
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
        .btn-outline-warning {
            border-color: #feca57;
            color: #feca57;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .btn-outline-warning:hover {
            background-color: #feca57;
            color: white;
            transform: scale(1.05);
        }
        .btn-outline-danger {
            border-color: #ff6b6b;
            color: #ff6b6b;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .btn-outline-danger:hover {
            background-color: #ff6b6b;
            color: white;
            transform: scale(1.05);
        }
        .badge {
            background: linear-gradient(45deg, #48cae4, #023e8a) !important;
        }
        .form-control, .form-select {
            border-radius: 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #ff6b6b;
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 107, 0.25);
        }
        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .text-muted.italic {
            font-style: italic;
            color: #6c757d;
        }
        .fw-bold.mb-4.text-center {
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        .mt-4 a {
            color: #feca57;
            transition: all 0.3s ease;
        }
        .mt-4 a:hover {
            color: #ff6b6b;
            text-decoration: none;
        }
        .animate-fade-in {
            animation: fadeIn 1s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<div class="container py-5 animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="fw-bold mb-4 text-center"><i class="bi bi-mortarboard-fill me-2"></i>Manajemen Kelas & Program Studi</h2>

            <div class="card shadow-sm mb-5">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i><?= $edit ? 'Edit Data Kelas' : 'Tambah Kelas & Prodi Baru' ?></h5>
                </div>
                <div class="card-body p-4">
                    <form method="post" class="row g-3">
                        <input type="hidden" name="id" value="<?= $edit['id_kelas'] ?? '' ?>">
                        
                        <div class="col-md-7">
                            <label class="form-label fw-semibold"><i class="bi bi-building me-1"></i>Nama Program Studi</label>
                            <input type="text" name="prodi" class="form-control" 
                                   placeholder="Contoh: Teknik Informatika" 
                                   value="<?= $edit['prodi'] ?? '' ?>" required>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-semibold"><i class="bi bi-calendar-event me-1"></i>Semester</label>
                            <select name="semester" class="form-select" required>
                                <option value="" hidden>Pilih Semester</option>
                                <?php for($i=1; $i<=8; $i++): ?>
                                    <option value="<?= $i ?>" <?= (isset($edit['semester']) && $edit['semester'] == $i) ? 'selected' : '' ?>>
                                        <i class="bi bi-circle-fill me-1"></i>Semester <?= $i ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="col-12 mt-4 text-end">
                            <?php if($edit): ?> 
                                <a href="kelas.php" class="btn btn-light px-4 me-2 text-muted"><i class="bi bi-x-circle me-1"></i>Batal</a> 
                            <?php endif; ?>
                            <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>" class="btn btn-primary px-5 fw-bold">
                                <i class="bi bi-check-circle me-1"></i><?= $edit ? 'Simpan Perubahan' : 'Daftarkan Kelas' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive bg-white rounded-3 shadow-sm p-3">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="8%"><i class="bi bi-hash"></i> No</th>
                            <th><i class="bi bi-building"></i> Program Studi</th>
                            <th class="text-center"><i class="bi bi-calendar"></i> Semester</th>
                            <th><i class="bi bi-tags"></i> Identitas Kelas (Otomatis)</th>
                            <th class="text-center"><i class="bi bi-gear"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $q = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY prodi ASC, semester ASC");
                        while($d = mysqli_fetch_array($q)){
                        ?>
                        <tr>
                            <td class="text-center fw-bold"><?= $no++ ?></td>
                            <td class="fw-semibold"><i class="bi bi-book me-2"></i><?= $d['prodi'] ?></td>
                            <td class="text-center"><span class="badge bg-secondary"><i class="bi bi-circle-fill me-1"></i>Smt <?= $d['semester'] ?></span></td>
                            <td class="text-muted italic"><i class="bi bi-tag me-2"></i><?= $d['nama_kelas'] ?></td>
                            <td class="text-center">
                                <a href="?edit=<?= $d['id_kelas'] ?>" class="btn btn-sm btn-outline-warning mx-1" title="Edit"><i class="bi bi-pencil"></i> Edit</a>
                                <a href="?hapus=<?= $d['id_kelas'] ?>" class="btn btn-sm btn-outline-danger mx-1" onclick="return confirm('Hapus data ini?')" title="Hapus"><i class="bi bi-trash"></i> Hapus</a>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>