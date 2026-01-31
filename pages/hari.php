<?php
// Mulai session untuk mengecek apakah admin sudah login
session_start();
require_once "../config/koneksi.php";

// 1. KEAMANAN: Cek apakah session login ada. Jika tidak, tendang ke login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login_admin") {
    header("location:../login.php?pesan=belum_login");
    exit;
}

// Kita hapus semua logika Backend Simpan, Update, dan Hapus 
// Karena data hari sudah dianggap paten di database.
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Hari - Fixed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: #333;
        }
        .container { padding-top: 50px; }
        .card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.95);
        }
        .header-section {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }
        .table-container {
            border-radius: 15px;
            overflow: hidden;
            background: white;
        }
        .table thead {
            background: linear-gradient(45deg, #48cae4, #023e8a);
            color: white;
        }
        .badge-fixed {
            background: linear-gradient(45deg, #4ecdc4, #44a08d);
            border: none;
            padding: 8px 15px;
        }
        .info-alert {
            background: rgba(72, 202, 228, 0.1);
            border-left: 5px solid #48cae4;
            color: #023e8a;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="header-section">
                <h2 class="fw-bold"><i class="fas fa-calendar-check me-2"></i>Daftar Hari Perkuliahan</h2>
                <p class="opacity-75">Data hari bersifat permanen dan digunakan sebagai acuan jadwal.</p>
            </div>

            <div class="card p-4 shadow">
                <div class="info-alert p-3 mb-4">
                    <i class="fas fa-info-circle me-2"></i> <strong>Informasi:</strong> Data hari di bawah ini telah dikunci (Read-Only) untuk menjaga konsistensi database jadwal.
                </div>

                <div class="table-container shadow-sm border">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th width="15%" class="ps-4"><i class="fas fa-hashtag"></i> ID</th>
                                <th><i class="fas fa-calendar-day"></i> Nama Hari</th>
                                <th width="25%" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            // Mengambil data hari urut berdasarkan ID (1=Senin, dst)
                            $q = mysqli_query($koneksi, "SELECT * FROM hari ORDER BY id_hari ASC");
                            
                            if (mysqli_num_rows($q) == 0) {
                                echo "<tr><td colspan='3' class='text-center text-muted py-4'>Data hari belum di-input ke database.</td></tr>";
                            }

                            while($d = mysqli_fetch_array($q)){
                            ?>
                            <tr>
                                <td class="ps-4 fw-bold text-muted"><?= $d['id_hari'] ?></td>
                                <td>
                                    <span class="fw-bold" style="font-size: 1.1rem; color: #764ba2;">
                                        <?= $d['nama_hari'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill badge-fixed">
                                        <i class="fas fa-lock me-1"></i> Permanen
                                    </span>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
                    </a>
                    <span class="text-muted small align-self-center italic">Total: 6 Hari Kerja</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>