<?php
session_start();
require_once "config/koneksi.php";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password_input = trim($_POST['password']);
    $captcha_input = trim($_POST['captcha']);

    // Validasi Captcha
    if ($captcha_input != $_SESSION["captcha_session"]) {
        echo "<script>alert('Captcha Salah!'); window.location='login.php';</script>";
        exit;
    }

    // Ubah inputan password menjadi MD5
    $password_md5 = md5($password_input);

    // Cari user di database
    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
    $data  = mysqli_fetch_assoc($query);

    if ($data) {
        if ($password_md5 == $data['password']) {
            // --- LOGIKA LOGIN BERHASIL ---
            $_SESSION['status']  = "login_admin";
            $_SESSION['id_user'] = $data['id_user']; 
            $_SESSION['username']= $data['username'];
            $_SESSION['nama']    = $data['nama_lengkap'];
            $_SESSION['level']   = $data['level']; 
            
            header("Location: pages/dashboard.php");
            exit;
        } else {
            echo "<script>alert('Password MD5 Tidak Cocok!'); window.location='login.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Username Tidak Ditemukan!'); window.location='login.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SISKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            /* GANTI NAMA FILE DISINI SESUAI GAMBAR KEDUA KAMU */
            background-image: url('assets/image/gedung.jpg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0; 
            font-family: 'Segoe UI', sans-serif; 
        }

        .login-card { 
            /* Menggunakan backdrop blur agar modern dan transparan */
            background: rgba(13, 17, 23, 0.8); 
            backdrop-filter: blur(10px);
            padding: 40px; 
            border-radius: 12px; 
            width: 100%; 
            max-width: 400px; 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            box-shadow: 0 10px 25px rgba(0,0,0,0.5); 
        }

        .login-header { text-align: center; color: #ffffff; margin-bottom: 30px; }
        .login-header i { font-size: 50px; color: #2f81f7; margin-bottom: 10px; }
        .form-label { color: #c9d1d9; font-size: 14px; margin-bottom: 8px; }
        
        .form-control { 
            background-color: rgba(13, 17, 23, 0.6); 
            border: 1px solid #30363d; 
            color: #ffffff; 
            padding: 10px 15px; 
        }
        
        .form-control:focus { 
            background-color: rgba(13, 17, 23, 0.8); 
            border-color: #2f81f7; 
            color: #ffffff; 
            box-shadow: none; 
        }

        .input-group-text { 
            background-color: rgba(13, 17, 23, 0.6); 
            border: 1px solid #30363d; 
            border-left: none; 
            color: #8b949e; 
            cursor: pointer; 
        }

        .btn-login { 
            background-color: #238636; 
            border: none; 
            color: white; 
            padding: 12px; 
            width: 100%; 
            font-weight: 600; 
            margin-top: 20px; 
            transition: 0.3s; 
        }
        
        .btn-login:hover { background-color: #2ea043; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #8b949e; text-decoration: none; font-size: 13px; }
        .back-link:hover { color: #ffffff; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <i class="fas fa-user-shield"></i>
        <h4 class="fw-bold">ADMIN LOGIN</h4>
        <p class="small text-secondary m-0">Silahkan masuk ke akun Anda</p>
    </div>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Username" required autocomplete="off">
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <input type="password" name="password" id="password" class="form-control" placeholder="Password" required style="border-right: none;">
                <span class="input-group-text" onclick="togglePassword()">
                    <i class="fas fa-eye" id="toggleIcon"></i>
                </span>
            </div>
        </div>

        <div class="mb-3">
            <div class="d-flex align-items-center mb-2">
                <img src="captcha.php" id="img-captcha" class="rounded border me-2" alt="captcha">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="document.getElementById('img-captcha').src='captcha.php?'+Math.random();">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            <input type="text" name="captcha" class="form-control" placeholder="Kode Captcha" required autocomplete="off">
        </div>

        <button type="submit" name="login" class="btn btn-login">MASUK</button>
    </form>

    <a href="index.php" class="back-link">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Portal Publik
    </a>
</div>

<script>
    function togglePassword() {
        const passwordField = document.getElementById("password");
        const toggleIcon = document.getElementById("toggleIcon");
        if (passwordField.type === "password") {
            passwordField.type = "text";
            toggleIcon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            passwordField.type = "password";
            toggleIcon.classList.replace("fa-eye-slash", "fa-eye");
        }
    }
</script>

</body>
</html>