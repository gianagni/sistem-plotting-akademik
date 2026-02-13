<?php
session_start();
include '../config/database.php';

if ($_SESSION['status'] != "login" || $_SESSION['role'] != "Admin") {
    header("location:../auth/login.php?pesan=belum_login");
    exit();
}

// LOGIC TAHUN AKADEMIK
if (isset($_POST['tambah_ta'])) {
    $tahun = $_POST['tahun'];
    $sem = $_POST['semester'];
    mysqli_query($koneksi, "INSERT INTO tahun_akademik (tahun, semester, status) VALUES ('$tahun', '$sem', 'Nonaktif')");
    header("location:plotting.php?tab=ta&status=sukses_tambah");
}

if (isset($_GET['aktifkan_ta'])) {
    $id = $_GET['aktifkan_ta'];
    mysqli_query($koneksi, "UPDATE tahun_akademik SET status='Nonaktif'");
    mysqli_query($koneksi, "UPDATE tahun_akademik SET status='Aktif' WHERE id_ta='$id'");
    header("location:plotting.php?tab=ta&status=sukses_aktif");
}

if (isset($_GET['hapus_ta'])) {
    $id = $_GET['hapus_ta'];
    mysqli_query($koneksi, "DELETE FROM tahun_akademik WHERE id_ta='$id'");
    header("location:plotting.php?tab=ta&status=sukses_hapus");
}

// LOGIC PLOTING
$ta_aktif_q = mysqli_query($koneksi, "SELECT * FROM tahun_akademik WHERE status='Aktif' LIMIT 1");
$ta_aktif = mysqli_fetch_assoc($ta_aktif_q);
$id_ta_aktif = $ta_aktif ? $ta_aktif['id_ta'] : 0;

if (isset($_POST['tambah_ploting'])) {
    if ($id_ta_aktif == 0) {
        header("location:plotting.php?status=gagal_ta");
    } else {
        $dosen = $_POST['id_dosen'];
        $mk = $_POST['id_mk'];
        $kelas = $_POST['id_kelas'];
        $jadwal = $_POST['id_jadwal'];

        $q_pengampu = "INSERT INTO pengampu (id_dosen, id_mk, id_kelas, id_ta) VALUES ('$dosen', '$mk', '$kelas', '$id_ta_aktif')";
        if (mysqli_query($koneksi, $q_pengampu)) {
            $id_pengampu_baru = mysqli_insert_id($koneksi);
            mysqli_query($koneksi, "INSERT INTO ploting_mengajar (id_pengampu, id_jadwal, status) VALUES ('$id_pengampu_baru', '$jadwal', 'Disetujui')");
            header("location:plotting.php?tab=plot&status=sukses_tambah");
        } else {
            header("location:plotting.php?tab=plot&status=gagal");
        }
    }
}

if (isset($_GET['hapus_plot'])) {
    $id_plot = $_GET['hapus_plot'];
    $id_pengampu = $_GET['id_pengampu'];
    
    mysqli_query($koneksi, "DELETE FROM ploting_mengajar WHERE id_ploting='$id_plot'");
    mysqli_query($koneksi, "DELETE FROM pengampu WHERE id_pengampu='$id_pengampu'");
    
    header("location:plotting.php?tab=plot&status=sukses_hapus");
}

$tab_aktif = isset($_GET['tab']) ? $_GET['tab'] : 'plot';

// DATA REFERENSI
$data_dosen = []; $d = mysqli_query($koneksi, "SELECT * FROM dosen ORDER BY nama_dosen ASC"); while($x=mysqli_fetch_assoc($d)){ $data_dosen[] = $x; }
$data_mk = []; $m = mysqli_query($koneksi, "SELECT * FROM mata_kuliah ORDER BY nama_mk ASC"); while($x=mysqli_fetch_assoc($m)){ $data_mk[] = $x; }
$data_kelas = []; $k = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas ASC"); while($x=mysqli_fetch_assoc($k)){ $data_kelas[] = $x; }
$data_jadwal = []; $j = mysqli_query($koneksi, "SELECT jd.*, r.nama_ruang FROM jadwal jd JOIN ruang_kelas r ON jd.id_ruang=r.id_ruang ORDER BY FIELD(jd.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), jd.jam_mulai ASC"); while($x=mysqli_fetch_assoc($j)){ $data_jadwal[] = $x; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ploting Mengajar - Minara College</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        .nav-tabs { border-bottom: none; margin-bottom: 20px; gap: 10px; }
        .nav-tabs .nav-link { border: none; border-radius: 50px; padding: 10px 25px; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.9rem; color: var(--minara-navy); background: #e9ecef; transition: all 0.3s; }
        .nav-tabs .nav-link.active { background-color: var(--minara-navy); color: var(--minara-gold); box-shadow: 0 5px 15px rgba(11, 26, 48, 0.2); }
        .nav-tabs .nav-link:hover:not(.active) { background: #dee2e6; transform: translateY(-2px); }

        .card-table { background: #fff; border: none; border-radius: 15px; padding: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.03); overflow: hidden; border-top: 4px solid var(--minara-gold); }
        .table tbody tr { transition: all 0.2s; }
        .table tbody tr:hover { background-color: #fcfcfc; }
        .table thead th { font-family: 'Poppins', sans-serif; font-weight: 600; color: #8898aa; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; border-bottom: 2px solid #f1f3f5; padding: 20px; }
        .table tbody td { padding: 18px 20px; border-bottom: 1px solid #f1f3f5; color: #525f7f; vertical-align: middle; }
        
        .animate-up { animation: fadeUp 0.6s ease-out forwards; opacity: 0; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .btn-add { background: var(--minara-navy); color: var(--minara-gold); border-radius: 50px; font-weight: 600; border: none; padding: 8px 20px; transition: 0.3s; }
        .btn-add:hover { background: #16345e; color: #fff; transform: translateY(-2px); }
        .btn-sm-del { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: #f8d7da; color: #721c24; border:none; transition: 0.2s; }
        .btn-sm-del:hover { background: #dc3545; color: #fff; }
        .btn-sm-check { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: #d1e7dd; color: #0f5132; border:none; transition: 0.2s; margin-right: 5px; }
        .btn-sm-check:hover { background: #198754; color: #fff; }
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
                <li class="nav-item"><a class="nav-link active" href="plotting.php"><i class="bi bi-diagram-3-fill"></i><span>Ploting Pengajar</span></a></li>
                <li class="nav-item"><a class="nav-link" href="monitoring.php"><i class="bi bi-speedometer2"></i><span>Monitoring Beban</span></a></li>
                <li class="nav-item mt-5 pt-3 mx-2 border-top"><a class="nav-link text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-left text-danger"></i><span>Keluar</span></a></li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 animate-up">
            <div>
                <h2 class="page-title">Ploting Mengajar</h2>
                <p class="text-muted m-0 small">Atur pembagian tugas mengajar dan jadwal dosen.</p>
            </div>
        </div>

        <ul class="nav nav-tabs animate-up delay-1" id="myTab" role="tablist">
            <li class="nav-item"><button class="nav-link <?php if($tab_aktif=='plot') echo 'active'; ?>" id="plot-tab" data-bs-toggle="tab" data-bs-target="#plot-content" type="button">Data Ploting</button></li>
            <li class="nav-item"><button class="nav-link <?php if($tab_aktif=='ta') echo 'active'; ?>" id="ta-tab" data-bs-toggle="tab" data-bs-target="#ta-content" type="button"><i class="bi bi-calendar-range me-1"></i> Tahun Akademik</button></li>
        </ul>

        <div class="tab-content animate-up delay-2" id="myTabContent">
            
            <div class="tab-pane fade <?php if($tab_aktif=='plot') echo 'show active'; ?>" id="plot-content">
                
                <?php if($id_ta_aktif == 0) { ?>
                    <div class="alert alert-warning shadow-sm border-0 rounded-4 p-4 text-center">
                        <i class="bi bi-exclamation-triangle-fill fs-1 text-warning mb-2 d-block"></i>
                        <h5 class="fw-bold">Belum Ada Tahun Akademik Aktif!</h5>
                        <p class="mb-0">Silakan buka tab "Tahun Akademik" dan aktifkan salah satu semester.</p>
                    </div>
                <?php } else { ?>
                    
                    <div class="card-table">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                            <h6 class="m-0 fw-bold text-dark"><i class="bi bi-diagram-3 me-2"></i> Daftar Ploting (TA: <?= $ta_aktif['tahun'].' '.$ta_aktif['semester'] ?>)</h6>
                            <button class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#modalPlot">+ Ploting Baru</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead><tr><th>DOSEN PENGAMPU</th><th>MATA KULIAH</th><th>KELAS</th><th>JADWAL & RUANG</th><th class="text-end">AKSI</th></tr></thead>
                                <tbody>
                                    <?php
                                    $q_plot = mysqli_query($koneksi, "SELECT pl.id_ploting, p.id_pengampu, d.nama_dosen, mk.nama_mk, mk.sks, k.nama_kelas, j.hari, j.jam_mulai, r.nama_ruang FROM ploting_mengajar pl JOIN pengampu p ON pl.id_pengampu = p.id_pengampu JOIN dosen d ON p.id_dosen = d.id_dosen JOIN mata_kuliah mk ON p.id_mk = mk.id_mk JOIN kelas k ON p.id_kelas = k.id_kelas JOIN jadwal j ON pl.id_jadwal = j.id_jadwal JOIN ruang_kelas r ON j.id_ruang = r.id_ruang WHERE p.id_ta = '$id_ta_aktif' ORDER BY d.nama_dosen ASC");
                                    
                                    while($row = mysqli_fetch_assoc($q_plot)){ ?>
                                    <tr>
                                        <td class="fw-bold text-dark"><?= $row['nama_dosen'] ?></td>
                                        <td><?= $row['nama_mk'] ?> <span class="badge bg-light text-secondary border ms-1"><?= $row['sks'] ?> SKS</span></td>
                                        <td><span class="badge bg-info bg-opacity-10 text-info"><?= $row['nama_kelas'] ?></span></td>
                                        <td><div class="small fw-bold"><?= $row['hari'] ?>, <?= date('H:i', strtotime($row['jam_mulai'])) ?></div><div class="small text-muted"><i class="bi bi-geo-alt me-1"></i> <?= $row['nama_ruang'] ?></div></td>
                                        <td class="text-end"><a href="javascript:void(0)" onclick="hapusPlot(<?= $row['id_ploting'] ?>, <?= $row['id_pengampu'] ?>)" class="btn btn-sm-del"><i class="bi bi-trash"></i></a></td>
                                    </tr>
                                    <?php } if(mysqli_num_rows($q_plot) == 0) { ?> <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data plotting.</td></tr> <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="tab-pane fade <?php if($tab_aktif=='ta') echo 'show active'; ?>" id="ta-content">
                <div class="card-table">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center"><h6 class="m-0 fw-bold">Master Tahun Akademik</h6><button class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#modalTa">+ Tahun Baru</button></div>
                    <table class="table mb-0">
                        <thead><tr><th>Tahun Ajaran</th><th>Semester</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                        <tbody>
                            <?php $q_ta = mysqli_query($koneksi, "SELECT * FROM tahun_akademik ORDER BY id_ta DESC"); while($r = mysqli_fetch_assoc($q_ta)){ ?>
                            <tr>
                                <td class="fw-bold font-monospace"><?= $r['tahun'] ?></td><td><?= $r['semester'] ?></td>
                                <td><?php if($r['status'] == 'Aktif') { ?><span class="badge bg-success bg-opacity-10 text-success px-3">Aktif</span><?php } else { ?><span class="badge bg-secondary bg-opacity-10 text-secondary">Nonaktif</span><?php } ?></td>
                                <td class="text-end"><?php if($r['status'] != 'Aktif') { ?><a href="plotting.php?aktifkan_ta=<?= $r['id_ta'] ?>&tab=ta" class="btn btn-sm-check" title="Set Aktif"><i class="bi bi-check-lg"></i></a><?php } ?><a href="javascript:void(0)" onclick="hapusTa(<?= $r['id_ta'] ?>)" class="btn btn-sm-del"><i class="bi bi-trash"></i></a></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </main>

    <div class="modal fade" id="modalTa"><div class="modal-dialog"><div class="modal-content"><form method="POST"><div class="modal-header border-0"><h5 class="modal-title fw-bold">Tahun Akademik Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><label>Tahun Ajaran</label><input type="text" name="tahun" class="form-control" placeholder="2025/2026" required></div><div class="mb-3"><label>Semester</label><select name="semester" class="form-select"><option>Ganjil</option><option>Genap</option></select></div></div><div class="modal-footer border-0"><button class="btn btn-primary btn-add w-100" name="tambah_ta">Simpan</button></div></form></div></div></div>

    <div class="modal fade" id="modalPlot"><div class="modal-dialog modal-lg"><div class="modal-content"><form method="POST"><div class="modal-header border-0"><h5 class="modal-title fw-bold">Buat Ploting Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-6 mb-3"><label class="fw-bold small">Pilih Dosen</label><select name="id_dosen" class="form-select" required><option value="">-- Pilih --</option><?php foreach($data_dosen as $x){ echo "<option value='$x[id_dosen]'>$x[nama_dosen]</option>"; } ?></select></div>
                <div class="col-md-6 mb-3"><label class="fw-bold small">Pilih Mata Kuliah</label><select name="id_mk" class="form-select" required><option value="">-- Pilih --</option><?php foreach($data_mk as $x){ echo "<option value='$x[id_mk]'>$x[nama_mk] ($x[sks] SKS)</option>"; } ?></select></div>
                <div class="col-md-6 mb-3"><label class="fw-bold small">Pilih Kelas</label><select name="id_kelas" class="form-select" required><option value="">-- Pilih --</option><?php foreach($data_kelas as $x){ echo "<option value='$x[id_kelas]'>$x[nama_kelas]</option>"; } ?></select></div>
                <div class="col-md-6 mb-3"><label class="fw-bold small">Pilih Slot Jadwal</label><select name="id_jadwal" class="form-select" required><option value="">-- Pilih --</option><?php foreach($data_jadwal as $x){ echo "<option value='$x[id_jadwal]'>$x[hari], " . date('H:i', strtotime($x['jam_mulai'])) . " - $x[nama_ruang]</option>"; } ?></select></div>
            </div>
        </div>
        <div class="modal-footer border-0"><button class="btn btn-primary btn-add w-100" name="tambah_ploting">Simpan Ploting</button></div>
    </form></div></div></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function hapusTa(id) { Swal.fire({ title: 'Hapus TA?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#0b1a30', cancelButtonColor: '#d33', confirmButtonText: 'Ya' }).then((result) => { if (result.isConfirmed) { window.location.href = "plotting.php?hapus_ta=" + id + "&tab=ta"; } }) }
        function hapusPlot(idPlot, idPengampu) { Swal.fire({ title: 'Hapus Ploting?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#0b1a30', cancelButtonColor: '#d33', confirmButtonText: 'Ya' }).then((result) => { if (result.isConfirmed) { window.location.href = "plotting.php?hapus_plot=" + idPlot + "&id_pengampu=" + idPengampu + "&tab=plot"; } }) }

        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        if(status == 'sukses_tambah') Swal.fire('Berhasil!', 'Data baru disimpan.', 'success');
        if(status == 'sukses_aktif') Swal.fire('Aktif!', 'TA berhasil diaktifkan.', 'success');
        if(status == 'sukses_hapus') Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success');
        if(status == 'gagal_ta') Swal.fire('Gagal!', 'Tidak ada TA Aktif!', 'error');
        
        if(status) { const tab = urlParams.get('tab') || 'plot'; window.history.replaceState(null, null, window.location.pathname + "?tab=" + tab); }
    </script>
</body>
</html>