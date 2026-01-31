<?php
// Mulai session untuk mengecek apakah admin sudah login
session_start();
require_once "../config/koneksi.php";

// 1. KEAMANAN: Cek apakah session login ada. Jika tidak, tendang ke login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login_admin") {
    header("location:../login.php?pesan=belum_login");
    exit;
}

$filter_kelas = $_GET['kelas'] ?? '';

// 1. Rentang jam kuliah
$list_jam = [
    '07:00', '08:00', '09:00', '10:00', '11:00', '12:00', 
    '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'
];

// 2. Ambil Nama Hari
$days_query = mysqli_query($koneksi, "SELECT * FROM hari ORDER BY id_hari");
$hari_list = [];
while($h = mysqli_fetch_array($days_query)) {
    $hari_list[$h['id_hari']] = $h['nama_hari'];
}

// 3. Mapping Jadwal
$jadwal_kalender = [];
$sql = "SELECT j.*, m.nama_matkul, d.nama_dosen, r.nama_ruang, k.nama_kelas 
        FROM jadwal_kuliah j
        JOIN mata_kuliah m ON j.id_matkul = m.id_matkul
        JOIN dosen d ON j.id_dosen = d.id_dosen
        JOIN ruang r ON j.id_ruang = r.id_ruang
        JOIN kelas k ON j.id_kelas = k.id_kelas";

if($filter_kelas) $sql .= " WHERE j.id_kelas = '$filter_kelas'";

$res = mysqli_query($koneksi, $sql);
while($row = mysqli_fetch_array($res)) {
    $jam_key = substr($row['jam_mulai'], 0, 2) . ":00";
    $jadwal_kalender[$row['id_hari']][$jam_key][] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weekly Schedule - SISKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-color: #4361ee;
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        body { 
            background: #f0f2f5; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1a1c1e;
        }

        .page-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #4361ee 100%);
            padding: 40px 0 80px;
            color: white;
            margin-bottom: -50px;
        }

        .calendar-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .table-responsive {
            max-height: 70vh;
            overflow-y: auto;
        }

        .table-calendar thead th {
            position: sticky;
            top: 0;
            background: white;
            z-index: 10;
            padding: 20px 10px;
            border-bottom: 2px solid #f1f5f9;
            text-align: center;
            color: #64748b;
            font-size: 0.85rem;
            text-transform: uppercase;
        }

        .time-col {
            background: #f8fafc !important;
            font-weight: 700;
            color: #94a3b8;
            font-size: 0.75rem;
            width: 80px;
            text-align: center;
            vertical-align: middle;
        }

        .slot {
            height: 140px;
            min-width: 180px;
            padding: 8px !important;
            border: 1px solid #f1f5f9;
            background-color: #fff;
        }

        .event-item {
            background: #ffffff;
            border-radius: 12px;
            padding: 10px;
            margin-bottom: 8px;
            border-left: 4px solid var(--primary-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .matkul-name {
            font-weight: 700;
            font-size: 0.8rem;
            color: #1e293b;
            display: block;
            line-height: 1.2;
            margin-bottom: 4px;
        }

        .info-tag {
            font-size: 0.65rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 2px;
        }

        .badge-room {
            background: #e0e7ff;
            color: #4361ee;
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.6rem;
        }

        /* Nav Buttons */
        .btn-action {
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }

        /* --- PERBAIKAN PRINT CSS --- */
        @media print {
            @page {
                size: landscape;
                margin: 10mm;
            }
            
            body { background: white !important; }

            .d-print-none, .btn-action, .card.mb-4, .page-header p {
                display: none !important;
            }

            .page-header {
                background: none !important;
                color: black !important;
                padding: 0 !important;
                margin-bottom: 20px !important;
            }

            .calendar-card {
                box-shadow: none !important;
                border: 1px solid #000 !important;
                border-radius: 0 !important;
                overflow: visible !important;
            }

            .table-responsive {
                overflow: visible !important;
                max-height: none !important;
            }

            .table-calendar thead th {
                background: #f1f5f9 !important;
                color: black !important;
                border: 1px solid #000 !important;
                position: static !important;
            }

            .slot {
                height: auto !important;
                border: 1px solid #000 !important;
                min-width: 100px !important;
                background-color: white !important;
            }

            .event-item {
                border: 1px solid #ddd !important;
                break-inside: avoid;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body>

<div class="page-header d-print-none">
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold m-0 text-white">Jadwal Kuliah Mingguan</h2>
                <p class="opacity-75 m-0 small">Pastikan nama kampus benar untuk akses cetak</p>
            </div>
            <div class="d-flex gap-2">
                <a href="view_jadwal.php" class="btn btn-light btn-action text-primary">
                    <i class="fa fa-arrow-left me-2"></i>Kembali
                </a>
                <button onclick="verifikasiCetak()" class="btn btn-dark btn-action">
                    <i class="fa fa-print me-2"></i>Cetak / Simpan PDF
                </button>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4 pb-5">
    <div class="card border-0 shadow-sm rounded-4 mb-4 d-print-none" style="margin-top: 20px;">
        <div class="card-body py-3">
            <form method="get" class="row align-items-center g-3">
                <div class="col-auto">
                    <span class="text-muted fw-bold small"><i class="fa fa-filter me-2 text-primary"></i>Tampilkan Untuk:</span>
                </div>
                <div class="col-md-4">
                    <select name="kelas" class="form-select border-0 bg-light rounded-3" onchange="this.form.submit()">
                        <option value="">-- Pilih Kelas / Prodi --</option>
                        <?php
                        $qk = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY prodi, semester");
                        while($dk = mysqli_fetch_array($qk)) {
                            $s = ($filter_kelas == $dk['id_kelas']) ? 'selected' : '';
                            echo "<option value='$dk[id_kelas]' $s>$dk[prodi] - Semester $dk[semester] ($dk[nama_kelas])</option>";
                        }
                        ?>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="d-none d-print-block text-center mb-4">
        <h3 class="fw-bold">JADWAL KULIAH MINGGUAN</h3>
        <p class="small">Sistem Informasi Akademik Digital (SISKAD)</p>
        <hr>
    </div>

    <div class="calendar-card">
        <div class="table-responsive">
            <table class="table table-bordered m-0 table-calendar">
                <thead>
                    <tr>
                        <th class="time-col">WAKTU</th>
                        <?php foreach($hari_list as $h): ?>
                            <th><?= $h ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($list_jam as $jam): ?>
                    <tr>
                        <td class="time-col"><?= $jam ?></td>
                        <?php foreach($hari_list as $id_hari => $nama_hari): ?>
                        <td class="slot">
                            <?php 
                            if(isset($jadwal_kalender[$id_hari][$jam])):
                                foreach($jadwal_kalender[$id_hari][$jam] as $item):
                            ?>
                                <div class="event-item">
                                    <span class="matkul-name"><?= $item['nama_matkul'] ?></span>
                                    <div class="info-tag"><i class="fa fa-user-circle"></i> <?= $item['nama_dosen'] ?></div>
                                    <div class="info-tag"><i class="fa fa-clock text-primary"></i> <?= substr($item['jam_mulai'],0,5) ?> - <?= substr($item['jam_selesai'],0,5) ?></div>
                                    <div class="mt-2 d-flex justify-content-between align-items-center">
                                        <span class="badge-room">R. <?= $item['nama_ruang'] ?></span>
                                        <span class="text-muted" style="font-size: 0.6rem;"><?= $item['nama_kelas'] ?></span>
                                    </div>
                                </div>
                            <?php 
                                endforeach;
                            endif; 
                            ?>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function verifikasiCetak() {
    Swal.fire({
        title: 'Autentikasi Kampus',
        text: "Silakan masukkan Nama Kampus untuk mengunduh PDF",
        input: 'text',
        inputPlaceholder: 'universitas islam mulia yogyakarta',
        showCancelButton: true,
        confirmButtonText: 'Verifikasi',
        confirmButtonColor: '#4361ee',
        cancelButtonText: 'Batal',
        preConfirm: (input) => {
            const passwordBenar = 'universitas islam mulia yogyakarta'; 
            if (input.toLowerCase() === passwordBenar) {
                return true;
            } else {
                Swal.showValidationMessage('Nama kampus salah! Gunakan nama lengkap resmi.');
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // PERBAIKAN UTAMA: Berikan jeda 500ms agar SweetAlert benar-benar tertutup
            // sehingga browser tidak memprint overlay/halaman kosong.
            setTimeout(function() {
                window.print();
            }, 500);
        }
    });
}
</script>
</body>
</html>