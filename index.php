<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Akademik - Selamat Datang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            /* Perubahan di sini: Menggunakan background-image langsung tanpa linear-gradient */
            background-image: url('assets/image/kampus.jpg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: white;
            margin: 0;
        }
        .welcome-card {
            /* Backdrop blur ini akan menjaga tulisan tetap terbaca meskipun background terang */
            background: rgba(0, 0, 0, 0.4); 
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 40px;
            max-width: 800px;
            width: 90%;
            text-align: center;
        }
        .btn-portal {
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-student {
            background-color: #ffffff;
            color: #1a237e;
        }
        .btn-student:hover {
            background-color: #e8eaf6;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .btn-admin {
            background-color: transparent;
            color: #ffffff;
            border: 2px solid #ffffff;
        }
        .btn-admin:hover {
            background-color: rgba(255,255,255,0.1);
            color: #ffffff;
            transform: translateY(-3px);
        }
        .icon-circle {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
        }
    </style>
</head>
<body>

    <div class="welcome-card shadow-lg">
        <div class="icon-circle">
            <i class="fa fa-university"></i>
        </div>
        <h1 class="fw-bold mb-2">SISTEM PENJADWALAN KULIAH</h1>
        <p class="lead mb-5 opacity-75">Selamat datang di portal akademik. Silahkan pilih menu akses di bawah ini sesuai kebutuhan Anda.</p>
        
        <div class="row g-3 justify-content-center">
            <div class="col-md-6">
                <a href="pages/view_jadwal.php" class="btn btn-student btn-portal w-100 shadow">
                    <i class="fa fa-calendar-alt me-2"></i> Lihat Jadwal Kuliah
                </a>
                <p class="mt-2 small opacity-50">Akses Publik (Mahasiswa & Dosen)</p>
            </div>
            
            <div class="col-md-6">
                <a href="login.php" class="btn btn-admin btn-portal w-100">
                    <i class="fa fa-lock me-2"></i> Panel Admin
                </a>
                <p class="mt-2 small opacity-50">Khusus Petugas Akademik</p>
            </div>
        </div>

        <div class="mt-5 border-top pt-4 opacity-50 small">
            &copy; <?= date('Y') ?> Management System Kampus. All Rights Reserved.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>