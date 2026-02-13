<?php
session_start();
include '../config/database.php';

// Cek jika sudah login
if (isset($_SESSION['status']) && $_SESSION['status'] == "login") {
    if ($_SESSION['role'] == "Admin") header("location:../admin/index.php");
    else if ($_SESSION['role'] == "Dosen") header("location:../dosen/index.php");
}

// Logic Login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); 

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $data['role'];
        $_SESSION['status'] = "login";

        if ($data['role'] == "Admin") header("location:../admin/index.php");
        else if ($data['role'] == "Dosen") header("location:../dosen/index.php");
        else header("location:../index.php");
    } else {
        $error = "Username atau Password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Minara College</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        :root { --minara-navy: #0b1a30; --minara-gold: #c5a028; --text-grey: #6c757d; }
        body { font-family: 'Nunito', sans-serif; height: 100vh; overflow: hidden; background-color: #fff; margin: 0; }
        
        /* PRELOADER */
        #preloader { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: var(--minara-navy); z-index: 9999; display: flex; justify-content: center; align-items: center; transition: opacity 0.8s ease-out, visibility 0.8s ease-out; }
        .preloader-logo { width: 140px; animation: goldPulse 2s infinite ease-in-out; }
        @keyframes goldPulse { 0%, 100% { transform: scale(1); filter: drop-shadow(0 0 0 rgba(197, 160, 40, 0)); } 50% { transform: scale(1.05); filter: drop-shadow(0 0 20px rgba(197, 160, 40, 0.6)); } }
        .preloader-hidden { opacity: 0; visibility: hidden; }

        /* LAYOUT */
        .container-fluid, .row { height: 100%; }
        
        .left-side { background-image: url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center; position: relative; }
        .overlay { background: linear-gradient(180deg, rgba(11, 26, 48, 0.9) 0%, rgba(11, 26, 48, 0.6) 100%); position: absolute; top: 0; left: 0; right: 0; bottom: 0; }

        .right-side { background-color: #ffffff; display: flex; align-items: center; justify-content: center; padding: 40px; position: relative; }
        .login-wrap { width: 100%; max-width: 420px; }

        /* JUDUL GANTENG (Revisi Font) */
        .brand-title { 
            font-family: 'Nunito', sans-serif; /* Ganti ke Nunito biar lebih smooth */
            font-weight: 800; /* Extra Bold */
            color: var(--minara-navy); 
            font-size: 2.2rem; /* Ukuran pas */
            margin-bottom: 10px; 
            letter-spacing: -0.5px; /* Rapatkan dikit biar padat */
        }
        
        .brand-description { 
            color: var(--text-grey); 
            font-size: 0.95rem; 
            line-height: 1.6; 
            margin-bottom: 35px; 
        }

        /* FORM STYLES */
        .input-group-seamless { border: 1px solid #e0e0e0; border-radius: 12px; padding: 10px 15px; transition: all 0.3s ease; background: #fcfcfc; display: flex; align-items: center; margin-bottom: 20px; }
        .input-group-seamless:focus-within { border-color: var(--minara-navy); box-shadow: 0 0 0 4px rgba(11, 26, 48, 0.05); background: #fff; }
        .input-icon { color: #adb5bd; font-size: 1.2rem; margin-right: 15px; transition: 0.3s; }
        .input-group-seamless:focus-within .input-icon { color: var(--minara-navy); }
        .form-control-seamless { border: none; background: transparent; width: 100%; font-size: 0.95rem; font-weight: 600; color: #495057; padding: 5px 0; }
        .form-control-seamless:focus { outline: none; }
        .form-control-seamless::placeholder { color: #ced4da; font-weight: 400; }
        
        .label-float { font-size: 0.75rem; font-weight: 700; color: var(--minara-navy); margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 0.5px; }

        .btn-login { background-color: var(--minara-navy); color: #fff; padding: 14px; border-radius: 12px; border: none; width: 100%; font-family: 'Nunito', sans-serif; font-weight: 700; font-size: 1rem; transition: all 0.3s; margin-top: 10px; box-shadow: 0 4px 15px rgba(11, 26, 48, 0.15); }
        .btn-login:hover { background-color: #16345e; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(11, 26, 48, 0.25); }

        .copyright { position: absolute; bottom: 20px; width: 100%; text-align: center; font-size: 0.75rem; color: #adb5bd; left: 0; }
        .animate-up { animation: fadeUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; opacity: 0; transform: translateY(30px); }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
        .delay-1 { animation-delay: 0.1s; } .delay-2 { animation-delay: 0.2s; }
    </style>
</head>
<body>

    <div id="preloader"><img src="../assets/img/minara_logo.png" class="preloader-logo"></div>

    <div class="container-fluid g-0">
        <div class="row g-0">
            <div class="col-lg-7 d-none d-lg-block left-side">
                <div class="overlay d-flex flex-column justify-content-center align-items-center text-white">
                    <img src="../assets/img/minara_logo.png" width="120" class="mb-4 animate-up">
                    <h1 class="animate-up delay-1 fw-bold" style="font-family: 'Poppins'; letter-spacing: 3px;">MINARA COLLEGE</h1>
                    <p class="animate-up delay-2 opacity-75 small">Sistem Informasi Akademik Terintegrasi</p>
                </div>
            </div>

            <div class="col-lg-5 right-side">
                <div class="login-wrap">
                    
                    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "logout"): ?>
                        <div class="alert alert-success border-0 py-2 small mb-4 animate-up" style="background: #d1e7dd; color: #0f5132;"><i class="bi bi-check-circle me-2"></i> Berhasil keluar sistem.</div>
                    <?php endif; ?>
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger border-0 py-2 small mb-4 animate-up" style="background: #f8d7da; color: #842029;"><i class="bi bi-exclamation-triangle me-2"></i> <?= $error ?></div>
                    <?php endif; ?>

                    <div class="mb-2 animate-up">
                        <span class="badge bg-light text-primary border px-3 py-2 rounded-pill mb-3 fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">PORTAL AKADEMIK</span>
                        
                        <h2 class="brand-title">Selamat Datang</h2>
                        
                        <p class="brand-description">
                            Sistem Manajemen Akademik <b>Minara College</b>. <br>
                            Silakan masuk untuk mengelola data perkuliahan.
                        </p>
                    </div>

                    <form method="POST" class="animate-up delay-1">
                        <div class="mb-3">
                            <label class="label-float">Username / NIDN</label>
                            <div class="input-group-seamless">
                                <i class="bi bi-person input-icon"></i>
                                <input type="text" name="username" class="form-control-seamless" placeholder="Masukkan ID Pengguna" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="label-float">Kata Sandi</label>
                            <div class="input-group-seamless">
                                <i class="bi bi-lock input-icon"></i>
                                <input type="password" name="password" class="form-control-seamless" placeholder="••••••••" required>
                            </div>
                        </div>
                        <button type="submit" name="login" class="btn-login">Masuk Aplikasi <i class="bi bi-arrow-right ms-2"></i></button>
                        <div class="text-center mt-4">
                            <a href="#" class="text-decoration-none text-muted small hover-navy">Lupa kata sandi?</a>
                        </div>
                    </form>

                </div>
                <div class="copyright animate-up delay-2">&copy; 2026 Nandito Gianza Agni</div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                var preloader = document.getElementById('preloader');
                preloader.classList.add('preloader-hidden');
                setTimeout(function() { preloader.style.display = 'none'; }, 800);
            }, 1000); 
        });
    </script>
</body>
</html>