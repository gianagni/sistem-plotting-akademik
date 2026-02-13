<?php
session_start();
include '../config/database.php';

// Cek Login Khusus Dosen
if ($_SESSION['status'] != "login" || $_SESSION['role'] != "Dosen") {
    header("location:../auth/login.php?pesan=belum_login");
    exit();
}

// 1. AMBIL DATA DOSEN YANG LOGIN
$nidn_login = $_SESSION['username']; // Username dosen adalah NIDN
$q_dosen = mysqli_query($koneksi, "SELECT * FROM dosen WHERE nidn='$nidn_login'");
$dosen = mysqli_fetch_assoc($q_dosen);
$id_dosen = $dosen['id_dosen'];

// 2. AMBIL TAHUN AKADEMIK AKTIF
$q_ta = mysqli_query($koneksi, "SELECT * FROM tahun_akademik WHERE status='Aktif' LIMIT 1");
$ta = mysqli_fetch_assoc($q_ta);
$id_ta = $ta ? $ta['id_ta'] : 0;
$label_ta = $ta ? $ta['tahun']." (".$ta['semester'].")" : "Belum Ada Semester Aktif";

// 3. HITUNG TOTAL SKS & KELAS 
$total_sks = 0;
$total_kelas = 0;

if($id_ta != 0) {
    // Hitung SKS dari tabel pengampu
    $q_beban = mysqli_query($koneksi, "SELECT SUM(mk.sks) as total_sks, COUNT(p.id_pengampu) as jumlah_kelas 
                                       FROM pengampu p 
                                       JOIN mata_kuliah mk ON p.id_mk=mk.id_mk 
                                       WHERE p.id_dosen='$id_dosen' AND p.id_ta='$id_ta'");
    $beban = mysqli_fetch_assoc($q_beban);
    $total_sks = $beban['total_sks'] ?? 0;
    $total_kelas = $beban['jumlah_kelas'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Dosen - Minara College</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        :root { --minara-navy: #0b1a30; --minara-gold: #c5a028; --body-bg: #f4f7f6; }
        body { font-family: 'Nunito', sans-serif; background-color: var(--body-bg); }

        /* NAVBAR PREMIUM */
        .navbar { background-color: #fff; box-shadow: 0 2px 15px rgba(0,0,0,0.04); padding: 15px 0; }
        .navbar-brand img { height: 45px; margin-right: 10px; }
        .navbar-brand span { font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--minara-navy); letter-spacing: 1px; }
        
        .nav-link { color: #555; font-weight: 600; margin-left: 20px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { color: var(--minara-navy); }
        .nav-link.active { color: var(--minara-gold); }

        /* PROFILE CARD */
        .card-profile { background: linear-gradient(135deg, var(--minara-navy) 0%, #1a3a6e 100%); color: white; border: none; border-radius: 20px; overflow: hidden; position: relative; }
        .card-profile::after { content: ''; position: absolute; bottom: 0; right: 0; width: 150px; height: 150px; background: url('../assets/img/minara_logo.png') no-repeat center; background-size: contain; opacity: 0.1; transform: translate(30px, 30px); }
        
        .avatar-box { width: 70px; height: 70px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; color: var(--minara-gold); font-weight: bold; border: 2px solid rgba(255,255,255,0.3); }

        /* SCHEDULE CARD */
        .card-schedule { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); background: #fff; overflow: hidden; margin-bottom: 20px; border-left: 5px solid transparent; transition: 0.3s; }
        .card-schedule:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.06); }
        
        .day-badge { width: 100%; padding: 10px; text-align: center; font-weight: bold; font-family: 'Poppins'; border-radius: 10px; color: #fff; }
        .bg-senin { background: #4e73df; }
        .bg-selasa { background: #1cc88a; }
        .bg-rabu { background: #36b9cc; }
        .bg-kamis { background: #f6c23e; }
        .bg-jumat { background: #e74a3b; }
        .bg-sabtu { background: #858796; }

        .time-box { font-size: 1.1rem; font-weight: 800; color: var(--minara-navy); }
        .room-badge { background: #f8f9fa; border: 1px solid #e3e6f0; color: #555; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; }

        .stat-box { background: #fff; border-radius: 15px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); text-align: center; border-bottom: 4px solid var(--minara-gold); }
        .stat-num { font-size: 2rem; font-weight: 700; color: var(--minara-navy); line-height: 1; }
        .stat-label { font-size: 0.8rem; color: #888; letter-spacing: 1px; text-transform: uppercase; margin-top: 5px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="../assets/img/minara_logo.png" alt="Logo">
                <span>PORTAL DOSEN</span>
            </a>
            <div class="ms-auto d-flex align-items-center">
                <span class="text-muted small me-3 d-none d-md-block">Login sebagai: <b><?php echo $dosen['nama_dosen']; ?></b></span>
                <a href="../auth/logout.php" class="btn btn-outline-danger btn-sm px-3 rounded-pill"><i class="bi bi-box-arrow-right"></i> Keluar</a>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 100px;">
        
        <div class="row g-4 mb-5">
            <div class="col-md-8">
                <div class="card-profile p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="avatar-box me-4">
                            <?php echo substr($dosen['nama_dosen'], 0, 1); ?>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1">Selamat Datang, <?php echo $dosen['gelar'] ? $dosen['nama_dosen'].', '.$dosen['gelar'] : $dosen['nama_dosen']; ?></h4>
                            <p class="mb-0 opacity-75 small">NIDN: <?php echo $dosen['nidn']; ?> | Status: <?php echo $dosen['status']; ?></p>
                            <div class="mt-3">
                                <span class="badge bg-white text-dark bg-opacity-25 border border-white border-opacity-25 px-3 py-2 rounded-pill">
                                    <i class="bi bi-calendar-check me-1"></i> TA Aktif: <b><?php echo $label_ta; ?></b>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-2 col-6">
                <div class="stat-box h-100">
                    <i class="bi bi-book-half fs-3 text-secondary mb-2 d-block"></i>
                    <div class="stat-num"><?php echo $total_sks; ?></div>
                    <div class="stat-label">Total SKS</div>
                </div>
            </div>
            <div class="col-md-2 col-6">
                <div class="stat-box h-100">
                    <i class="bi bi-mortarboard fs-3 text-secondary mb-2 d-block"></i>
                    <div class="stat-num"><?php echo $total_kelas; ?></div>
                    <div class="stat-label">Total Kelas</div>
                </div>
            </div>
        </div>

        <h5 class="fw-bold text-dark mb-3 ps-2 border-start border-4 border-warning">Jadwal Mengajar Anda</h5>
        
        <?php if($id_ta == 0) { ?>
            <div class="alert alert-info text-center py-5 rounded-4">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" width="80" class="mb-3 opacity-50">
                <p class="text-muted m-0">Belum ada Tahun Akademik aktif. Hubungi Admin.</p>
            </div>
        <?php } else { 

            $q_jadwal = mysqli_query($koneksi, "
                SELECT mk.nama_mk, mk.sks, k.nama_kelas, j.hari, j.jam_mulai, j.jam_selesai, r.nama_ruang, l.nama_lokasi
                FROM ploting_mengajar pm
                JOIN pengampu p ON pm.id_pengampu = p.id_pengampu
                JOIN mata_kuliah mk ON p.id_mk = mk.id_mk
                JOIN kelas k ON p.id_kelas = k.id_kelas
                JOIN jadwal j ON pm.id_jadwal = j.id_jadwal
                JOIN ruang_kelas r ON j.id_ruang = r.id_ruang
                JOIN lokasi_mengajar l ON r.id_lokasi = l.id_lokasi
                WHERE p.id_dosen = '$id_dosen' 
                AND p.id_ta = '$id_ta'
                AND pm.status = 'Disetujui'
                ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), j.jam_mulai ASC
            ");

            if(mysqli_num_rows($q_jadwal) > 0) {
                while($j = mysqli_fetch_assoc($q_jadwal)) {
                    // Warna badge hari
                    $bg_hari = 'bg-secondary';
                    if($j['hari']=='Senin') $bg_hari='bg-senin';
                    elseif($j['hari']=='Selasa') $bg_hari='bg-selasa';
                    elseif($j['hari']=='Rabu') $bg_hari='bg-rabu';
                    elseif($j['hari']=='Kamis') $bg_hari='bg-kamis';
                    elseif($j['hari']=='Jumat') $bg_hari='bg-jumat';
        ?>
            <div class="card-schedule p-3">
                <div class="row align-items-center">
                    <div class="col-md-2 mb-3 mb-md-0">
                        <div class="day-badge <?php echo $bg_hari; ?>">
                            <div style="font-size: 1.2rem;"><?php echo strtoupper($j['hari']); ?></div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0 text-center text-md-start">
                        <div class="time-box">
                            <i class="bi bi-clock me-1"></i> 
                            <?php echo date('H:i', strtotime($j['jam_mulai'])); ?> - <?php echo date('H:i', strtotime($j['jam_selesai'])); ?>
                        </div>
                        <small class="text-muted">WIB</small>
                    </div>
                    <div class="col-md-4 mb-2 mb-md-0">
                        <h5 class="fw-bold text-dark m-0"><?php echo $j['nama_mk']; ?></h5>
                        <div class="d-flex align-items-center mt-1 text-muted small">
                            <span class="me-3"><i class="bi bi-journal-bookmark me-1"></i> <?php echo $j['sks']; ?> SKS</span>
                            <span><i class="bi bi-people me-1"></i> Kelas <?php echo $j['nama_kelas']; ?></span>
                        </div>
                    </div>
                    <div class="col-md-3 text-center text-md-end">
                        <div class="room-badge" title="Lokasi: <?php echo $j['nama_lokasi']; ?>">
                            <i class="bi bi-geo-alt-fill text-danger"></i> <?php echo $j['nama_ruang']; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php 
                } // end while
            } else { // Jika belum ada jadwal
        ?>
            <div class="text-center py-5 text-muted bg-white rounded-4 shadow-sm">
                <i class="bi bi-calendar-x fs-1 d-block mb-3 opacity-25"></i>
                Belum ada jadwal mengajar yang diploting untuk Anda semester ini.
            </div>
        <?php } } ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>