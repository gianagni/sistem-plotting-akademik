<?php
session_start();
include '../config/database.php';

if ($_SESSION['status'] != "login" || $_SESSION['role'] != "Admin") {
    header("location:../auth/login.php?pesan=belum_login");
    exit();
}

// AMBIL TA AKTIF
$q_ta = mysqli_query($koneksi, "SELECT * FROM tahun_akademik WHERE status='Aktif' LIMIT 1");
$ta = mysqli_fetch_assoc($q_ta);
$id_ta = $ta ? $ta['id_ta'] : 0;
$label_ta = $ta ? $ta['tahun']." (".$ta['semester'].")" : "Belum Ada TA Aktif";

// DATA MONITORING
$data_monitoring = [];
if($id_ta != 0) {
    $query = mysqli_query($koneksi, "
        SELECT d.nidn, d.nama_dosen, d.status as status_peg,
               COUNT(p.id_pengampu) as jum_kelas,
               COALESCE(SUM(mk.sks), 0) as total_sks
        FROM dosen d
        LEFT JOIN pengampu p ON d.id_dosen = p.id_dosen AND p.id_ta = '$id_ta'
        LEFT JOIN mata_kuliah mk ON p.id_mk = mk.id_mk
        GROUP BY d.id_dosen
        ORDER BY total_sks DESC, d.nama_dosen ASC
    ");
    while($r = mysqli_fetch_assoc($query)){ $data_monitoring[] = $r; }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Beban - Minara College</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        :root { --minara-navy: #0b1a30; --minara-gold: #c5a028; --sidebar-bg: #ffffff; --body-bg: #f8f9fa; }
        body { font-family: 'Nunito', sans-serif; background-color: var(--body-bg); overflow-x: hidden; }

        .sidebar { width: 280px; height: 100vh; position: fixed; top: 0; left: 0; background-color: var(--sidebar-bg); z-index: 1000; box-shadow: 0 0 30px rgba(0,0,0,0.05); border-right: 1px solid rgba(0,0,0,0.03); overflow-y: auto; -ms-overflow-style: none; scrollbar-width: none; }
        .sidebar::-webkit-scrollbar { display: none; }
        .sidebar-brand { padding: 40px 20px; display: flex; justify-content: center; align-items: center; }
        .logo-frame { width: 110px; height: 110px; background: rgba(11, 26, 48, 0.03); border: 1px solid rgba(11, 26, 48, 0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.4s ease; }
        .logo-frame:hover { transform: translateY(-3px); background: rgba(11, 26, 48, 0.05); }
        .logo-img { width: 75px; height: auto; filter: drop-shadow(0 5px 10px rgba(0,0,0,0.15)); }

        .nav-link { color: #8898aa; padding: 16px 30px; font-size: 0.95rem; font-weight: 600; display: flex; align-items: center; transition: all 0.3s; border-radius: 12px; margin: 8px 15px; }
        .nav-link i { margin-right: 20px; font-size: 1.25rem; color: #ced4da; width: 25px; text-align: center; transition: all 0.3s; }
        .nav-link:hover { color: var(--minara-navy); background-color: #f6f9fc; }
        .nav-link:hover i { color: var(--minara-gold); }
        .nav-link.active { background-color: var(--minara-navy); color: #fff !important; box-shadow: 0 5px 15px rgba(11, 26, 48, 0.15); }
        .nav-link.active i { color: var(--minara-gold) !important; }

        .main-content { margin-left: 280px; padding: 40px; }
        .page-title { font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--minara-navy); font-size: 1.75rem; }

        .card-table { background: #fff; border: none; border-radius: 15px; padding: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.03); overflow: hidden; border-top: 4px solid var(--minara-gold); }
        .table tbody tr { transition: all 0.2s; }
        .table tbody tr:hover { background-color: #fcfcfc; }
        .table thead th { font-family: 'Poppins', sans-serif; font-weight: 600; color: #8898aa; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; border-bottom: 2px solid #f1f3f5; padding: 20px; }
        .table tbody td { padding: 18px 20px; border-bottom: 1px solid #f1f3f5; color: #525f7f; vertical-align: middle; }
        
        .animate-up { animation: fadeUp 0.6s ease-out forwards; opacity: 0; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .progress { height: 8px; border-radius: 10px; background-color: #e9ecef; margin-top: 5px; }
        .progress-bar { border-radius: 10px; }

        @media print {
            .sidebar, .btn { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 0 !important; }
            body { background: white; }
            .card-table { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-brand"><div class="logo-frame"><img src="../assets/img/minara_logo.png" class="logo-img"></div></div>
        <div class="mt-3 px-2 pb-5">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link" href="dosen.php"><i class="bi bi-people-fill"></i><span>Data Dosen</span></a></li>
                <li class="nav-item"><a class="nav-link" href="matkul.php"><i class="bi bi-book-half"></i><span>Mata Kuliah</span></a></li>
                <li class="nav-item"><a class="nav-link" href="ruang.php"><i class="bi bi-building-fill"></i><span>Ruang & Kelas</span></a></li>
                <li class="nav-item"><a class="nav-link" href="jadwal.php"><i class="bi bi-calendar-week"></i><span>Jadwal Perkuliahan</span></a></li>
                <li class="nav-item"><a class="nav-link" href="plotting.php"><i class="bi bi-diagram-3-fill"></i><span>Ploting Pengajar</span></a></li>
                <li class="nav-item"><a class="nav-link active" href="monitoring.php"><i class="bi bi-speedometer2"></i><span>Monitoring Beban</span></a></li>
                <li class="nav-item mt-5 pt-3 mx-2 border-top"><a class="nav-link text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-left text-danger"></i><span>Keluar</span></a></li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 animate-up">
            <div><h2 class="page-title">Monitoring Beban Mengajar</h2><p class="text-muted m-0 small">Rekapitulasi SKS Dosen pada TA: <b><?php echo $label_ta; ?></b></p></div>
            <button onclick="window.print()" class="btn btn-outline-secondary rounded-pill px-4 btn-sm"><i class="bi bi-printer me-2"></i> Cetak Laporan</button>
        </div>

        <?php if($id_ta == 0) { ?>
            <div class="alert alert-warning text-center p-5 rounded-4 animate-up">
                <i class="bi bi-cone-striped fs-1 d-block mb-3"></i><h5 class="fw-bold">Belum Ada Semester Aktif</h5>
                <p>Silakan aktifkan Tahun Akademik terlebih dahulu di menu Ploting Pengajar.</p>
            </div>
        <?php } else { ?>

            <div class="card-table animate-up delay-1">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th class="ps-4">DOSEN</th><th>STATUS</th><th class="text-center">JML KELAS</th><th>TOTAL BEBAN SKS</th><th class="text-end pe-4">KETERANGAN</th></tr></thead>
                        <tbody>
                            <?php foreach($data_monitoring as $row): 
                                $sks = $row['total_sks'];
                                $persen = ($sks / 16) * 100; if($persen > 100) $persen = 100;
                                $bg_bar = "bg-success"; $ket = "Normal"; $text_ket = "text-success";
                                if($sks == 0) { $bg_bar = "bg-secondary"; $ket = "Belum Ada Jadwal"; $text_ket = "text-muted"; } 
                                else if($sks > 16) { $bg_bar = "bg-danger"; $ket = "Overload (>16)"; $text_ket = "text-danger fw-bold"; } 
                                else if($sks >= 12) { $bg_bar = "bg-warning"; $ket = "Beban Penuh"; $text_ket = "text-warning fw-bold"; }
                            ?>
                            <tr>
                                <td class="ps-4"><div class="fw-bold text-dark"><?php echo $row['nama_dosen']; ?></div><small class="text-muted font-monospace"><?php echo $row['nidn']; ?></small></td>
                                <td><?php echo ($row['status_peg'] == 'Tetap') ? '<span class="badge bg-primary bg-opacity-10 text-primary">Dosen Tetap</span>' : '<span class="badge bg-secondary bg-opacity-10 text-secondary">Tidak Tetap</span>'; ?></td>
                                <td class="text-center fw-bold fs-5 text-secondary"><?php echo $row['jum_kelas']; ?></td>
                                <td>
                                    <div class="d-flex justify-content-between small fw-bold mb-1"><span><?php echo $sks; ?> SKS</span><span class="text-muted">Max: 16</span></div>
                                    <div class="progress"><div class="progress-bar <?php echo $bg_bar; ?>" style="width: <?php echo $persen; ?>%"></div></div>
                                </td>
                                <td class="text-end pe-4"><span class="<?php echo $text_ket; ?> small"><i class="bi bi-circle-fill me-1" style="font-size: 6px; vertical-align: middle;"></i> <?php echo $ket; ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php } ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>