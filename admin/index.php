<?php
session_start();
include '../config/database.php';

if ($_SESSION['status'] != "login" || $_SESSION['role'] != "Admin") {
    header("location:../auth/login.php?pesan=belum_login");
    exit();
}

$dosen = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM dosen"));
$matkul = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM mata_kuliah"));
$ruang  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM ruang_kelas"));
$jadwal = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM jadwal"));

$dosen_tetap = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM dosen WHERE status='Tetap'"));
$dosen_lb = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM dosen WHERE status='Tidak Tetap'"));
$mk_wajib = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM mata_kuliah WHERE jenis='Wajib'"));
$mk_pilihan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM mata_kuliah WHERE jenis='Pilihan'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Minara College</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root { --minara-navy: #0b1a30; --minara-gold: #c5a028; --sidebar-bg: #ffffff; --body-bg: #f8f9fa; --text-muted: #8898aa; }
        body { font-family: 'Nunito', sans-serif; background-color: var(--body-bg); overflow-x: hidden; }

        .sidebar { width: 280px; height: 100vh; position: fixed; top: 0; left: 0; background-color: var(--sidebar-bg); z-index: 1000; box-shadow: 0 0 30px rgba(0,0,0,0.05); border-right: 1px solid rgba(0,0,0,0.03); overflow-y: auto; -ms-overflow-style: none; scrollbar-width: none; }
        .sidebar::-webkit-scrollbar { display: none; }
        .sidebar-brand { padding: 40px 20px; display: flex; justify-content: center; align-items: center; }
        .logo-frame { width: 110px; height: 110px; background: rgba(11, 26, 48, 0.03); border: 1px solid rgba(11, 26, 48, 0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.4s ease; }
        .logo-frame:hover { transform: translateY(-3px); background: rgba(11, 26, 48, 0.05); }
        .logo-img { width: 75px; height: auto; filter: drop-shadow(0 5px 10px rgba(0,0,0,0.15)); }

        .nav-link { color: var(--text-muted); padding: 16px 30px; font-size: 0.95rem; font-weight: 600; display: flex; align-items: center; transition: all 0.3s; border-radius: 12px; margin: 8px 15px; }
        .nav-link i { margin-right: 20px; font-size: 1.25rem; color: #ced4da; width: 25px; text-align: center; transition: all 0.3s; }
        .nav-link:hover { color: var(--minara-navy); background-color: #f6f9fc; }
        .nav-link:hover i { color: var(--minara-gold); }
        .nav-link.active { background-color: var(--minara-navy); color: #fff !important; box-shadow: 0 5px 15px rgba(11, 26, 48, 0.15); }
        .nav-link.active i { color: var(--minara-gold) !important; }

        .main-content { margin-left: 280px; padding: 40px; }
        .page-title { font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--minara-navy); font-size: 1.75rem; margin-bottom: 5px; }

        .header-clock { text-align: right; border-right: 4px solid var(--minara-gold); padding-right: 15px; }
        .time-text { font-family: 'Poppins', sans-serif; font-size: 1.8rem; font-weight: 700; color: var(--minara-navy); line-height: 1; font-variant-numeric: tabular-nums; }
        .date-text { font-size: 0.8rem; color: #8898aa; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-top: 3px; }
        .wib-badge { font-size: 0.8rem; color: var(--minara-gold); vertical-align: top; margin-left: 3px; font-weight: 600; }

        .card-stat { background: #fff; border: none; border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); transition: transform 0.3s; position: relative; overflow: hidden; height: 100%; }
        .card-stat:hover { transform: translateY(-7px); }
        .card-stat::before { content: ''; position: absolute; top: 0; left: 0; width: 5px; height: 100%; background: var(--minara-gold); }
        .stat-value { font-family: 'Poppins', sans-serif; font-size: 2.5rem; font-weight: 700; color: var(--minara-navy); line-height: 1; margin-bottom: 5px; }
        .stat-label { font-size: 0.8rem; letter-spacing: 1px; color: #8898aa; font-weight: 600; text-transform: uppercase; }
        .stat-icon { width: 60px; height: 60px; border-radius: 15px; background: #f6f9fc; color: var(--minara-navy); display: flex; justify-content: center; align-items: center; font-size: 1.75rem; }

        .card-chart { background: #fff; border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); height: 100%; }
        .chart-title { font-family: 'Poppins'; font-weight: 600; font-size: 1rem; color: var(--minara-navy); margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        
        .animate-up { opacity: 0; animation: fadeInUp 0.8s ease-out forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .delay-1 { animation-delay: 0.1s; } .delay-2 { animation-delay: 0.2s; }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-brand"><div class="logo-frame"><img src="../assets/img/minara_logo.png" class="logo-img" alt="Minara Logo"></div></div>
        <div class="mt-3 px-2 pb-5">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link active" href="index.php"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link" href="dosen.php"><i class="bi bi-people-fill"></i><span>Data Dosen</span></a></li>
                <li class="nav-item"><a class="nav-link" href="matkul.php"><i class="bi bi-book-half"></i><span>Mata Kuliah</span></a></li>
                <li class="nav-item"><a class="nav-link" href="ruang.php"><i class="bi bi-building-fill"></i><span>Ruang & Kelas</span></a></li>
                <li class="nav-item"><a class="nav-link" href="jadwal.php"><i class="bi bi-calendar-week"></i><span>Jadwal Perkuliahan</span></a></li>
                <li class="nav-item"><a class="nav-link" href="plotting.php"><i class="bi bi-diagram-3-fill"></i><span>Ploting Pengajar</span></a></li>
                <li class="nav-item"><a class="nav-link" href="monitoring.php"><i class="bi bi-speedometer2"></i><span>Monitoring Beban</span></a></li>
                <li class="nav-item mt-5 pt-3 mx-2 border-top"><a class="nav-link text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-left text-danger"></i><span>Keluar</span></a></li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-5 animate-up">
            <div>
                <h2 class="page-title">Dashboard Utama</h2>
                <p class="text-muted m-0">Ringkasan data akademik Minara College.</p>
            </div>
            
            <div class="header-clock">
                <div class="time-text">
                    <span id="liveTime">--:--:--</span><span class="wib-badge">WIB</span>
                </div>
                <div class="date-text" id="liveDate">...</div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6 col-lg-3 animate-up delay-1"><div class="card-stat"><div class="d-flex justify-content-between align-items-center h-100"><div><div class="stat-value"><?php echo $dosen; ?></div><span class="stat-label">TOTAL DOSEN</span></div><div class="stat-icon"><i class="bi bi-person-vcard"></i></div></div></div></div>
            <div class="col-md-6 col-lg-3 animate-up delay-1"><div class="card-stat"><div class="d-flex justify-content-between align-items-center h-100"><div><div class="stat-value"><?php echo $matkul; ?></div><span class="stat-label">MATA KULIAH</span></div><div class="stat-icon"><i class="bi bi-journal-bookmark"></i></div></div></div></div>
            <div class="col-md-6 col-lg-3 animate-up delay-2"><div class="card-stat"><div class="d-flex justify-content-between align-items-center h-100"><div><div class="stat-value"><?php echo $ruang; ?></div><span class="stat-label">RUANG KELAS</span></div><div class="stat-icon"><i class="bi bi-building"></i></div></div></div></div>
            <div class="col-md-6 col-lg-3 animate-up delay-2"><div class="card-stat"><div class="d-flex justify-content-between align-items-center h-100"><div><div class="stat-value"><?php echo $jadwal; ?></div><span class="stat-label">SLOT JADWAL</span></div><div class="stat-icon" style="background: rgba(197, 160, 40, 0.1); color: var(--minara-gold);"><i class="bi bi-calendar-check"></i></div></div></div></div>
        </div>

        <div class="row g-4 mb-4 animate-up delay-2">
            <div class="col-md-6"><div class="card-chart"><div class="chart-title"><i class="bi bi-pie-chart-fill text-primary"></i> Status Kepegawaian Dosen</div><div style="height: 200px; display: flex; justify-content: center;"><canvas id="chartDosen"></canvas></div></div></div>
            <div class="col-md-6"><div class="card-chart"><div class="chart-title"><i class="bi bi-diagram-2-fill text-warning"></i> Komposisi Mata Kuliah</div><div style="height: 200px; display: flex; justify-content: center;"><canvas id="chartMatkul"></canvas></div></div></div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }).replace(/\./g, ':');
            const dateString = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'short', year: 'numeric' });
            document.getElementById('liveTime').textContent = timeString;
            document.getElementById('liveDate').textContent = dateString;
        }
        setInterval(updateClock, 1000); updateClock();

        const ctxDosen = document.getElementById('chartDosen').getContext('2d');
        new Chart(ctxDosen, { type: 'pie', data: { labels: ['Dosen Tetap', 'Dosen Tidak Tetap'], datasets: [{ data: [<?php echo $dosen_tetap; ?>, <?php echo $dosen_lb; ?>], backgroundColor: ['#0b1a30', '#c5a028'], borderWidth: 0 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } } } });

        const ctxMatkul = document.getElementById('chartMatkul').getContext('2d');
        new Chart(ctxMatkul, { type: 'doughnut', data: { labels: ['Wajib', 'Pilihan'], datasets: [{ data: [<?php echo $mk_wajib; ?>, <?php echo $mk_pilihan; ?>], backgroundColor: ['#198754', '#0dcaf0'], borderWidth: 0 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } } } });
    </script>
</body>
</html>