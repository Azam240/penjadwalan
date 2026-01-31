<?php
// Mulai session untuk mengecek apakah admin sudah login
session_start();
require_once "../config/koneksi.php";

// 1. KEAMANAN: Cek apakah session login ada. Jika tidak, tendang ke login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login_admin") {
    header("location:../login.php?pesan=belum_login");
    exit;
}

/* ================= LOGIKA SIMPAN (INSERT) DENGAN TRIPLE CHECK ================= */
if (isset($_POST['simpan'])) {
    $id_matkul   = $_POST['id_matkul'];
    $id_dosen    = $_POST['id_dosen'];
    $id_ruang    = $_POST['id_ruang'];
    $id_kelas    = $_POST['id_kelas'];
    $id_hari     = $_POST['id_hari'];
    $jam_mulai   = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    // Query dasar untuk mengecek irisan waktu (Overlap)
    // Logika: Jam mulai baru berada di antara jam yang sudah ada ATAU jam selesai baru berada di antara jam yang sudah ada
    $overlap_query = "AND id_hari='$id_hari' AND (
        ('$jam_mulai' >= jam_mulai AND '$jam_mulai' < jam_selesai) OR 
        ('$jam_selesai' > jam_mulai AND '$jam_selesai' <= jam_selesai) OR
        (jam_mulai >= '$jam_mulai' AND jam_mulai < '$jam_selesai')
    )";

    // 1. Cek Bentrok Dosen
    $cek_dosen = mysqli_query($koneksi, "SELECT * FROM jadwal_kuliah WHERE id_dosen='$id_dosen' $overlap_query");
    
    // 2. Cek Bentrok Ruangan
    $cek_ruang = mysqli_query($koneksi, "SELECT * FROM jadwal_kuliah WHERE id_ruang='$id_ruang' $overlap_query");
    
    // 3. Cek Bentrok Kelas (Fitur Baru)
    $cek_kelas = mysqli_query($koneksi, "SELECT * FROM jadwal_kuliah WHERE id_kelas='$id_kelas' $overlap_query");

    if (mysqli_num_rows($cek_dosen) > 0) {
        echo "<script>alert('⚠️ GAGAL! Dosen tersebut sudah memiliki jadwal lain di jam ini.'); window.location='jadwal.php';</script>";
    } 
    else if (mysqli_num_rows($cek_ruang) > 0) {
        echo "<script>alert('⚠️ GAGAL! Ruangan sudah terpakai oleh mata kuliah lain.'); window.location='jadwal.php';</script>";
    } 
    else if (mysqli_num_rows($cek_kelas) > 0) {
        echo "<script>alert('⚠️ GAGAL! Kelas (Mahasiswa) sudah memiliki jadwal mata kuliah lain di jam ini.'); window.location='jadwal.php';</script>";
    } 
    else {
        // Jika lolos semua pengecekan, baru simpan ke database
        $insert = mysqli_query($koneksi, "INSERT INTO jadwal_kuliah VALUES (NULL,'$id_matkul','$id_dosen','$id_ruang','$id_kelas','$id_hari','$jam_mulai','$jam_selesai')");
        
        if($insert){
            echo "<script>alert('✅ Berhasil! Jadwal kuliah telah ditambahkan.'); window.location='jadwal.php';</script>";
        } else {
            echo "<script>alert('❌ Error: Gagal menyimpan ke database.');</script>";
        }
    }
}

/* ================= LOGIKA UPDATE (EDIT) ================= */
if (isset($_POST['update_data'])) {
    $id_jadwal = $_POST['id_jadwal'];
    $id_matkul = $_POST['id_matkul'];
    $id_dosen  = $_POST['id_dosen'];
    $id_ruang  = $_POST['id_ruang'];
    $id_kelas  = $_POST['id_kelas'];
    $id_hari   = $_POST['id_hari'];

    // Update dilakukan tanpa mengubah jam_mulai dan jam_selesai
    $exec = mysqli_query($koneksi, "UPDATE jadwal_kuliah SET 
        id_matkul='$id_matkul', 
        id_dosen='$id_dosen', 
        id_ruang='$id_ruang', 
        id_kelas='$id_kelas', 
        id_hari='$id_hari' 
        WHERE id_jadwal='$id_jadwal'");

    if($exec) {
        echo "<script>alert('✅ Perubahan berhasil disimpan!'); window.location='jadwal.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal memperbarui data');</script>";
    }
}

/* ================= LOGIKA HAPUS ================= */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM jadwal_kuliah WHERE id_jadwal='$id'");
    header("Location: jadwal.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Jadwal Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%); 
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            color: #333;
         }
        .card { border: none; border-radius: 15px; background: rgba(255, 255, 255, 0.98); shadow: 0 8px 32px rgba(0,0,0,0.3); }
        .card-header { background: #001970; color: white; border-radius: 15px 15px 0 0 !important; font-weight: bold; }
        .table thead { background: #f1f3f9; color: #1a237e; }
        .badge-jam { background: #e3f2fd; color: #0d47a1; border: 1px solid #bbdefb; font-weight: 600; }
        .btn-primary { background: #2979ff; border: none; border-radius: 8px; }
        .btn-warning { background: #ffc107; border: none; border-radius: 8px; color: #000; }
        .form-select, .form-control { border-radius: 8px; border: 1px solid #dee2e6; }
    </style>
</head>
<body>

<div class="container-fluid py-5 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-white"><i class="fa fa-calendar-alt me-2"></i> Manajemen Jadwal</h2>
        <a href="dashboard.php" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm"> Kembali</a>
    </div>

    <div class="row">
        <div class="col-lg-3">
            <div class="card shadow-sm mb-4">
                <div class="card-header py-3 text-center">Tambah Jadwal Baru</div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label class="small fw-bold">Mata Kuliah</label>
                            <select name="id_matkul" class="form-select" required>
                                <option value="" hidden>Pilih Matkul...</option>
                                <?php
                                $q_mk = mysqli_query($koneksi,"SELECT * FROM mata_kuliah");
                                while($dmk=mysqli_fetch_array($q_mk)){ echo "<option value='$dmk[id_matkul]'>$dmk[nama_matkul]</option>"; }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Dosen</label>
                            <select name="id_dosen" class="form-select" required>
                                <option value="" hidden>Pilih Dosen...</option>
                                <?php
                                $q_ds = mysqli_query($koneksi,"SELECT * FROM dosen");
                                while($dds=mysqli_fetch_array($q_ds)){ echo "<option value='$dds[id_dosen]'>$dds[nama_dosen]</option>"; }
                                ?>
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="small fw-bold">Kelas</label>
                                <select name="id_kelas" class="form-select" required>
                                    <?php
                                    $q_kls = mysqli_query($koneksi,"SELECT * FROM kelas");
                                    while($dkls=mysqli_fetch_array($q_kls)){ echo "<option value='$dkls[id_kelas]'>$dkls[nama_kelas]</option>"; }
                                    ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold">Ruang</label>
                                <select name="id_ruang" class="form-select" required>
                                    <?php
                                    $q_rg = mysqli_query($koneksi,"SELECT * FROM ruang");
                                    while($drg=mysqli_fetch_array($q_rg)){ echo "<option value='$drg[id_ruang]'>$drg[nama_ruang]</option>"; }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Hari</label>
                            <select name="id_hari" class="form-select" required>
                                <?php
                                $q_hr = mysqli_query($koneksi,"SELECT * FROM hari");
                                while($dhr=mysqli_fetch_array($q_hr)){ echo "<option value='$dhr[id_hari]'>$dhr[nama_hari]</option>"; }
                                ?>
                            </select>
                        </div>
                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <label class="small fw-bold text-primary">Jam Mulai</label>
                                <input type="time" name="jam_mulai" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold text-primary">Selesai</label>
                                <input type="time" name="jam_selesai" class="form-control" required>
                            </div>
                        </div>
                        <button name="simpan" class="btn btn-primary w-100 fw-bold py-2"><i class="fa fa-save me-1"></i> Simpan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card shadow-sm">
                <div class="table-responsive p-3">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr class="small text-uppercase">
                                <th class="text-center" width="5%">No</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen</th>
                                <th class="text-center">Kelas/Ruang</th>
                                <th class="text-center">Waktu</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $q_main = mysqli_query($koneksi, "SELECT j.*, m.nama_matkul, d.nama_dosen, k.nama_kelas, r.nama_ruang, h.nama_hari FROM jadwal_kuliah j 
                                JOIN mata_kuliah m ON j.id_matkul = m.id_matkul JOIN dosen d ON j.id_dosen = d.id_dosen 
                                JOIN kelas k ON j.id_kelas = k.id_kelas JOIN ruang r ON j.id_ruang = r.id_ruang JOIN hari h ON j.id_hari = h.id_hari
                                ORDER BY h.id_hari, j.jam_mulai ASC");
                            while($d = mysqli_fetch_array($q_main)){
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold"><?= $d['nama_matkul'] ?></div>
                                    <small class="text-muted">ID: JDW-<?= $d['id_jadwal'] ?></small>
                                </td>
                                <td><?= $d['nama_dosen'] ?></td>
                                <td class="text-center">
                                    <span class="badge bg-dark rounded-pill px-2 mb-1"><?= $d['nama_kelas'] ?></span><br>
                                    <span class="badge bg-secondary rounded-pill px-2"><?= $d['nama_ruang'] ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="fw-bold text-primary"><?= $d['nama_hari'] ?></div>
                                    <span class="badge badge-jam rounded-pill"><?= substr($d['jam_mulai'],0,5) ?> - <?= substr($d['jam_selesai'],0,5) ?></span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $d['id_jadwal'] ?>"><i class="fa fa-edit"></i></button>
                                    <a href="?hapus=<?= $d['id_jadwal'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus jadwal?')"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>

                            <div class="modal fade" id="editModal<?= $d['id_jadwal'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-warning">
                                            <h5 class="modal-title fw-bold text-dark"><i class="fa fa-edit me-2"></i>Edit Data Jadwal</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="post">
                                            <div class="modal-body">
                                                <input type="hidden" name="id_jadwal" value="<?= $d['id_jadwal'] ?>">
                                                <div class="mb-3">
                                                    <label class="small fw-bold">Mata Kuliah</label>
                                                    <select name="id_matkul" class="form-select">
                                                        <?php
                                                        $q_mk2 = mysqli_query($koneksi,"SELECT * FROM mata_kuliah");
                                                        while($m=mysqli_fetch_array($q_mk2)){
                                                            $sel = ($m['id_matkul']==$d['id_matkul'])?'selected':'';
                                                            echo "<option value='$m[id_matkul]' $sel>$m[nama_matkul]</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="small fw-bold">Dosen</label>
                                                    <select name="id_dosen" class="form-select">
                                                        <?php
                                                        $q_ds2 = mysqli_query($koneksi,"SELECT * FROM dosen");
                                                        while($ds=mysqli_fetch_array($q_ds2)){
                                                            $sel = ($ds['id_dosen']==$d['id_dosen'])?'selected':'';
                                                            echo "<option value='$ds[id_dosen]' $sel>$ds[nama_dosen]</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="row g-2 mb-3">
                                                    <div class="col-6">
                                                        <label class="small fw-bold">Kelas</label>
                                                        <select name="id_kelas" class="form-select">
                                                            <?php
                                                            $q_kls2 = mysqli_query($koneksi,"SELECT * FROM kelas");
                                                            while($kl=mysqli_fetch_array($q_kls2)){
                                                                $sel = ($kl['id_kelas']==$d['id_kelas'])?'selected':'';
                                                                echo "<option value='$kl[id_kelas]' $sel>$kl[nama_kelas]</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="small fw-bold">Ruangan</label>
                                                        <select name="id_ruang" class="form-select">
                                                            <?php
                                                            $q_rg2 = mysqli_query($koneksi,"SELECT * FROM ruang");
                                                            while($rg=mysqli_fetch_array($q_rg2)){
                                                                $sel = ($rg['id_ruang']==$d['id_ruang'])?'selected':'';
                                                                echo "<option value='$rg[id_ruang]' $sel>$rg[nama_ruang]</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="small fw-bold">Hari</label>
                                                    <select name="id_hari" class="form-select">
                                                        <?php
                                                        $q_hr2 = mysqli_query($koneksi,"SELECT * FROM hari");
                                                        while($hr=mysqli_fetch_array($q_hr2)){
                                                            $sel = ($hr['id_hari']==$d['id_hari'])?'selected':'';
                                                            echo "<option value='$hr[id_hari]' $sel>$hr[nama_hari]</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <label class="small fw-bold text-muted">Jam Mulai (Terkunci)</label>
                                                        <input type="text" class="form-control bg-light" value="<?= substr($d['jam_mulai'],0,5) ?>" readonly>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="small fw-bold text-muted">Selesai (Terkunci)</label>
                                                        <input type="text" class="form-control bg-light" value="<?= substr($d['jam_selesai'],0,5) ?>" readonly>
                                                    </div>
                                                </div>
                                                <p class="text-center x-small text-muted mt-3 italic" style="font-size: 0.75rem;">* Jam tidak dapat diedit untuk mencegah konflik jadwal sistem.</p>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" name="update_data" class="btn btn-warning rounded-pill px-4 fw-bold">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>