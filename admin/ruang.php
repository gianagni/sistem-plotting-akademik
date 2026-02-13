<?php
session_start();
include '../config/database.php';

if ($_SESSION['status'] != "login" || $_SESSION['role'] != "Admin") {
    header("location:../auth/login.php?pesan=belum_login");
    exit();
}

if (isset($_POST['tambah_lokasi'])) {
    $nama = $_POST['nama_lokasi'];
    $alamat = $_POST['alamat'];
    mysqli_query($koneksi, "INSERT INTO lokasi_mengajar (nama_lokasi, alamat) VALUES ('$nama', '$alamat')");
    header("location:ruang.php?tab=lokasi&status=sukses_tambah");
}
if (isset($_POST['update_lokasi'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_lokasi'];
    $alamat = $_POST['alamat'];
    mysqli_query($koneksi, "UPDATE lokasi_mengajar SET nama_lokasi='$nama', alamat='$alamat' WHERE id_lokasi='$id'");
    header("location:ruang.php?tab=lokasi&status=sukses_edit");
}
if (isset($_GET['hapus_lokasi'])) {
    $id = $_GET['hapus_lokasi'];
    mysqli_query($koneksi, "DELETE FROM lokasi_mengajar WHERE id_lokasi='$id'");
    header("location:ruang.php?tab=lokasi&status=sukses_hapus");
}

if (isset($_POST['tambah_prodi'])) {
    $kode = $_POST['kode_prodi'];
    $nama = $_POST['nama_prodi'];
    $jenjang = $_POST['jenjang'];
    mysqli_query($koneksi, "INSERT INTO program_studi (kode_prodi, nama_prodi, jenjang) VALUES ('$kode', '$nama', '$jenjang')");
    header("location:ruang.php?tab=prodi&status=sukses_tambah");
}
if (isset($_POST['update_prodi'])) {
    $id = $_POST['id'];
    $kode = $_POST['kode_prodi'];
    $nama = $_POST['nama_prodi'];
    $jenjang = $_POST['jenjang'];
    mysqli_query($koneksi, "UPDATE program_studi SET kode_prodi='$kode', nama_prodi='$nama', jenjang='$jenjang' WHERE id_prodi='$id'");
    header("location:ruang.php?tab=prodi&status=sukses_edit");
}
if (isset($_GET['hapus_prodi'])) {
    $id = $_GET['hapus_prodi'];
    mysqli_query($koneksi, "DELETE FROM program_studi WHERE id_prodi='$id'");
    header("location:ruang.php?tab=prodi&status=sukses_hapus");
}

if (isset($_POST['tambah_ruang'])) {
    $nama = $_POST['nama_ruang'];
    $kapasitas = $_POST['kapasitas'];
    $lokasi = $_POST['id_lokasi'];
    mysqli_query($koneksi, "INSERT INTO ruang_kelas (nama_ruang, kapasitas, id_lokasi) VALUES ('$nama', '$kapasitas', '$lokasi')");
    header("location:ruang.php?tab=ruang&status=sukses_tambah");
}
if (isset($_POST['update_ruang'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_ruang'];
    $kapasitas = $_POST['kapasitas'];
    $lokasi = $_POST['id_lokasi'];
    mysqli_query($koneksi, "UPDATE ruang_kelas SET nama_ruang='$nama', kapasitas='$kapasitas', id_lokasi='$lokasi' WHERE id_ruang='$id'");
    header("location:ruang.php?tab=ruang&status=sukses_edit");
}
if (isset($_GET['hapus_ruang'])) {
    $id = $_GET['hapus_ruang'];
    mysqli_query($koneksi, "DELETE FROM ruang_kelas WHERE id_ruang='$id'");
    header("location:ruang.php?tab=ruang&status=sukses_hapus");
}

if (isset($_POST['tambah_kelas'])) {
    $nama = $_POST['nama_kelas'];
    $prodi = $_POST['id_prodi'];
    $angkatan = $_POST['angkatan'];
    mysqli_query($koneksi, "INSERT INTO kelas (nama_kelas, id_prodi, angkatan) VALUES ('$nama', '$prodi', '$angkatan')");
    header("location:ruang.php?tab=kelas&status=sukses_tambah");
}
if (isset($_POST['update_kelas'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_kelas'];
    $prodi = $_POST['id_prodi'];
    $angkatan = $_POST['angkatan'];
    mysqli_query($koneksi, "UPDATE kelas SET nama_kelas='$nama', id_prodi='$prodi', angkatan='$angkatan' WHERE id_kelas='$id'");
    header("location:ruang.php?tab=kelas&status=sukses_edit");
}
if (isset($_GET['hapus_kelas'])) {
    $id = $_GET['hapus_kelas'];
    mysqli_query($koneksi, "DELETE FROM kelas WHERE id_kelas='$id'");
    header("location:ruang.php?tab=kelas&status=sukses_hapus");
}

$tab_aktif = isset($_GET['tab']) ? $_GET['tab'] : 'ruang';

$data_ruang = [];
$q_ruang = mysqli_query($koneksi, "SELECT r.*, l.nama_lokasi FROM ruang_kelas r LEFT JOIN lokasi_mengajar l ON r.id_lokasi=l.id_lokasi ORDER BY r.nama_ruang ASC");
while($r = mysqli_fetch_assoc($q_ruang)) { $data_ruang[] = $r; }

$data_kelas = [];
$q_kelas = mysqli_query($koneksi, "SELECT k.*, p.nama_prodi FROM kelas k LEFT JOIN program_studi p ON k.id_prodi=p.id_prodi ORDER BY k.nama_kelas ASC");
while($k = mysqli_fetch_assoc($q_kelas)) { $data_kelas[] = $k; }

$data_lokasi = [];
$q_lokasi = mysqli_query($koneksi, "SELECT * FROM lokasi_mengajar ORDER BY nama_lokasi ASC");
while($l = mysqli_fetch_assoc($q_lokasi)) { $data_lokasi[] = $l; }

$data_prodi = [];
$q_prodi = mysqli_query($koneksi, "SELECT * FROM program_studi ORDER BY nama_prodi ASC");
while($p = mysqli_fetch_assoc($q_prodi)) { $data_prodi[] = $p; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang & Kelas - Minara College</title>
    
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
        
        .btn-sm-action { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border:none; transition: 0.2s; margin-left: 5px; }
        .btn-edit { background: #fff3cd; color: #856404; }
        .btn-edit:hover { background: var(--minara-gold); color: #fff; }
        .btn-del { background: #f8d7da; color: #721c24; }
        .btn-del:hover { background: #dc3545; color: #fff; }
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
                <li class="nav-item"><a class="nav-link active" href="ruang.php"><i class="bi bi-building-fill"></i><span>Ruang & Kelas</span></a></li>
                <li class="nav-item"><a class="nav-link" href="jadwal.php"><i class="bi bi-calendar-week"></i><span>Jadwal Perkuliahan</span></a></li>
                <li class="nav-item"><a class="nav-link" href="plotting.php"><i class="bi bi-diagram-3-fill"></i><span>Ploting Pengajar</span></a></li>
                <li class="nav-item"><a class="nav-link" href="monitoring.php"><i class="bi bi-speedometer2"></i><span>Monitoring Beban</span></a></li>
                <li class="nav-item mt-5 pt-3 mx-2 border-top"><a class="nav-link text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-left text-danger"></i><span>Keluar</span></a></li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 animate-up">
            <div>
                <h2 class="page-title">Manajemen Ruang & Kelas</h2>
                <p class="text-muted m-0 small">Kelola data ruangan fisik dan kelas mahasiswa.</p>
            </div>
        </div>

        <ul class="nav nav-tabs animate-up delay-1" id="myTab" role="tablist">
            <li class="nav-item"><button class="nav-link <?php if($tab_aktif=='ruang') echo 'active'; ?>" id="ruang-tab" data-bs-toggle="tab" data-bs-target="#ruang-content" type="button">Data Ruangan</button></li>
            <li class="nav-item"><button class="nav-link <?php if($tab_aktif=='kelas') echo 'active'; ?>" id="kelas-tab" data-bs-toggle="tab" data-bs-target="#kelas-content" type="button">Kelas Mahasiswa</button></li>
            <li class="nav-item ms-auto"><span class="text-muted small me-2 mt-2 d-inline-block">Data Referensi:</span></li>
            <li class="nav-item"><button class="nav-link <?php if($tab_aktif=='lokasi') echo 'active'; ?>" id="lokasi-tab" data-bs-toggle="tab" data-bs-target="#lokasi-content" type="button"><i class="bi bi-geo-alt me-1"></i> Lokasi</button></li>
            <li class="nav-item"><button class="nav-link <?php if($tab_aktif=='prodi') echo 'active'; ?>" id="prodi-tab" data-bs-toggle="tab" data-bs-target="#prodi-content" type="button"><i class="bi bi-mortarboard me-1"></i> Prodi</button></li>
        </ul>

        <div class="tab-content animate-up delay-2" id="myTabContent">
            
            <div class="tab-pane fade <?php if($tab_aktif=='ruang') echo 'show active'; ?>" id="ruang-content">
                <div class="card-table">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                        <h6 class="m-0 fw-bold text-dark"><i class="bi bi-building me-2"></i> Daftar Ruangan</h6>
                        <button class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#modalRuang">+ Ruang Baru</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead><tr><th>Nama Ruang</th><th>Kapasitas</th><th>Lokasi</th><th class="text-end">Aksi</th></tr></thead>
                            <tbody>
                                <?php foreach($data_ruang as $r): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo $r['nama_ruang']; ?></td>
                                    <td><?php echo $r['kapasitas']; ?> Kursi</td>
                                    <td><span class="badge bg-secondary bg-opacity-10 text-secondary"><?php echo $r['nama_lokasi']; ?></span></td>
                                    <td class="text-end">
                                        <button class="btn btn-sm-action btn-edit" data-bs-toggle="modal" data-bs-target="#modalEditRuang<?= $r['id_ruang'] ?>"><i class="bi bi-pencil"></i></button>
                                        <a href="javascript:void(0)" onclick="hapus('ruang', '<?= $r['id_ruang'] ?>')" class="btn btn-sm-action btn-del"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade <?php if($tab_aktif=='kelas') echo 'show active'; ?>" id="kelas-content">
                <div class="card-table">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                        <h6 class="m-0 fw-bold text-dark"><i class="bi bi-people me-2"></i> Daftar Kelas Mahasiswa</h6>
                        <button class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#modalKelas">+ Kelas Baru</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead><tr><th>Nama Kelas</th><th>Prodi</th><th>Angkatan</th><th class="text-end">Aksi</th></tr></thead>
                            <tbody>
                                <?php foreach($data_kelas as $r): ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?php echo $r['nama_kelas']; ?></td>
                                    <td><?php echo $r['nama_prodi']; ?></td>
                                    <td><?php echo $r['angkatan']; ?></td>
                                    <td class="text-end">
                                        <button class="btn btn-sm-action btn-edit" data-bs-toggle="modal" data-bs-target="#modalEditKelas<?= $r['id_kelas'] ?>"><i class="bi bi-pencil"></i></button>
                                        <a href="javascript:void(0)" onclick="hapus('kelas', '<?= $r['id_kelas'] ?>')" class="btn btn-sm-action btn-del"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade <?php if($tab_aktif=='lokasi') echo 'show active'; ?>" id="lokasi-content">
                <div class="alert alert-info border-0 small"><i class="bi bi-info-circle me-1"></i> Data lokasi digunakan sebagai referensi Ruangan.</div>
                <div class="card-table">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center"><h6 class="m-0 fw-bold">Master Lokasi</h6><button class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#modalLokasi">+ Lokasi</button></div>
                    <table class="table mb-0">
                        <thead><tr><th>Nama Gedung</th><th>Alamat</th><th class="text-end">Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach($data_lokasi as $r): ?>
                            <tr>
                                <td class="fw-bold"><?php echo $r['nama_lokasi']; ?></td><td><?php echo $r['alamat']; ?></td>
                                <td class="text-end">
                                    <button class="btn btn-sm-action btn-edit" data-bs-toggle="modal" data-bs-target="#modalEditLokasi<?= $r['id_lokasi'] ?>"><i class="bi bi-pencil"></i></button>
                                    <a href="javascript:void(0)" onclick="hapus('lokasi', '<?= $r['id_lokasi'] ?>')" class="btn btn-sm-action btn-del"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade <?php if($tab_aktif=='prodi') echo 'show active'; ?>" id="prodi-content">
                <div class="card-table">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center"><h6 class="m-0 fw-bold">Master Prodi</h6><button class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#modalProdi">+ Prodi</button></div>
                    <table class="table mb-0">
                        <thead><tr><th>Kode</th><th>Nama Prodi</th><th>Jenjang</th><th class="text-end">Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach($data_prodi as $r): ?>
                            <tr>
                                <td class="font-monospace"><?php echo $r['kode_prodi']; ?></td><td class="fw-bold"><?php echo $r['nama_prodi']; ?></td><td><span class="badge bg-dark"><?php echo $r['jenjang']; ?></span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm-action btn-edit" data-bs-toggle="modal" data-bs-target="#modalEditProdi<?= $r['id_prodi'] ?>"><i class="bi bi-pencil"></i></button>
                                    <a href="javascript:void(0)" onclick="hapus('prodi', '<?= $r['id_prodi'] ?>')" class="btn btn-sm-action btn-del"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </main>
    
    <div class="modal fade" id="modalRuang"><div class="modal-dialog"><div class="modal-content"><form method="POST"><div class="modal-header border-0"><h5 class="modal-title fw-bold">Tambah Ruangan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><label>Nama Ruang</label><input type="text" name="nama_ruang" class="form-control" required></div><div class="mb-3"><label>Kapasitas</label><input type="number" name="kapasitas" class="form-control" required></div><div class="mb-3"><label>Lokasi</label><select name="id_lokasi" class="form-select" required><option value="">-- Pilih --</option><?php foreach($data_lokasi as $l){ echo "<option value='$l[id_lokasi]'>$l[nama_lokasi]</option>"; } ?></select></div></div><div class="modal-footer border-0"><button class="btn btn-primary btn-add w-100" name="tambah_ruang">Simpan</button></div></form></div></div></div>
    
    <div class="modal fade" id="modalKelas"><div class="modal-dialog"><div class="modal-content"><form method="POST"><div class="modal-header border-0"><h5 class="modal-title fw-bold">Tambah Kelas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><label>Nama Kelas</label><input type="text" name="nama_kelas" class="form-control" required></div><div class="mb-3"><label>Prodi</label><select name="id_prodi" class="form-select" required><option value="">-- Pilih --</option><?php foreach($data_prodi as $p){ echo "<option value='$p[id_prodi]'>$p[jenjang] - $p[nama_prodi]</option>"; } ?></select></div><div class="mb-3"><label>Angkatan</label><input type="number" name="angkatan" class="form-control" required></div></div><div class="modal-footer border-0"><button class="btn btn-primary btn-add w-100" name="tambah_kelas">Simpan</button></div></form></div></div></div>
    
    <div class="modal fade" id="modalLokasi"><div class="modal-dialog"><div class="modal-content"><form method="POST"><div class="modal-header border-0"><h5 class="modal-title fw-bold">Tambah Lokasi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><label>Nama Lokasi</label><input type="text" name="nama_lokasi" class="form-control" required></div><div class="mb-3"><label>Alamat</label><textarea name="alamat" class="form-control"></textarea></div></div><div class="modal-footer border-0"><button class="btn btn-primary btn-add w-100" name="tambah_lokasi">Simpan</button></div></form></div></div></div>
    
    <div class="modal fade" id="modalProdi"><div class="modal-dialog"><div class="modal-content"><form method="POST"><div class="modal-header border-0"><h5 class="modal-title fw-bold">Tambah Prodi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><label>Kode</label><input type="text" name="kode_prodi" class="form-control" required></div><div class="mb-3"><label>Nama Prodi</label><input type="text" name="nama_prodi" class="form-control" required></div><div class="mb-3"><label>Jenjang</label><select name="jenjang" class="form-select"><option>D3</option><option>S1</option><option>S2</option></select></div></div><div class="modal-footer border-0"><button class="btn btn-primary btn-add w-100" name="tambah_prodi">Simpan</button></div></form></div></div></div>

    <?php foreach($data_ruang as $r): ?>
    <div class="modal fade" id="modalEditRuang<?= $r['id_ruang'] ?>"><div class="modal-dialog"><div class="modal-content"><form method="POST">
        <div class="modal-header border-0"><h5 class="modal-title fw-bold">Edit Ruangan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><input type="hidden" name="id" value="<?= $r['id_ruang'] ?>">
            <div class="mb-3"><label>Nama Ruang</label><input type="text" name="nama_ruang" class="form-control" value="<?= $r['nama_ruang'] ?>" required></div>
            <div class="mb-3"><label>Kapasitas</label><input type="number" name="kapasitas" class="form-control" value="<?= $r['kapasitas'] ?>" required></div>
            <div class="mb-3"><label>Lokasi</label><select name="id_lokasi" class="form-select" required>
                <?php foreach($data_lokasi as $l){ $sel = ($l['id_lokasi']==$r['id_lokasi'])?'selected':''; echo "<option value='$l[id_lokasi]' $sel>$l[nama_lokasi]</option>"; } ?>
            </select></div>
        </div>
        <div class="modal-footer border-0"><button class="btn btn-primary btn-add w-100" name="update_ruang">Simpan Perubahan</button></div>
    </form></div></div></div>
    <?php endforeach; ?>

    <?php foreach($data_kelas as $r): ?>
    <div class="modal fade" id="modalEditKelas<?= $r['id_kelas'] ?>"><div class="modal-dialog"><div class="modal-content"><form method="POST">
        <div class="modal-header border-0"><h5 class="modal-title fw-bold">Edit Kelas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><input type="hidden" name="id" value="<?= $r['id_kelas'] ?>">
            <div class="mb-3"><label>Nama Kelas</label><input type="text" name="nama_kelas" class="form-control" value="<?= $r['nama_kelas'] ?>" required></div>
            <div class="mb-3"><label>Prodi</label><select name="id_prodi" class="form-select" required>
                <?php foreach($data_prodi as $p){ $sel = ($p['id_prodi']==$r['id_prodi'])?'selected':''; echo "<option value='$p[id_prodi]' $sel>$p[jenjang] - $p[nama_prodi]</option>"; } ?>
            </select></div>
            <div class="mb-3"><label>Angkatan</label><input type="number" name="angkatan" class="form-control" value="<?= $r['angkatan'] ?>" required></div>
        </div>
        <div class="modal-footer border-0"><button class="btn btn-primary btn-add w-100" name="update_kelas">Simpan Perubahan</button></div>
    </form></div></div></div>
    <?php endforeach; ?>

    <?php foreach($data_lokasi as $r): ?>
    <div class="modal fade" id="modalEditLokasi<?= $r['id_lokasi'] ?>"><div class="modal-dialog"><div class="modal-content"><form method="POST">
        <div class="modal-header border-0"><h5 class="modal-title fw-bold">Edit Lokasi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><input type="hidden" name="id" value="<?= $r['id_lokasi'] ?>">
            <div class="mb-3"><label>Nama Lokasi</label><input type="text" name="nama_lokasi" class="form-control" value="<?= $r['nama_lokasi'] ?>" required></div>
            <div class="mb-3"><label>Alamat</label><textarea name="alamat" class="form-control"><?= $r['alamat'] ?></textarea></div>
        </div>
        <div class="modal-footer border-0"><button class="btn btn-primary btn-add w-100" name="update_lokasi">Simpan Perubahan</button></div>
    </form></div></div></div>
    <?php endforeach; ?>

    <?php foreach($data_prodi as $r): ?>
    <div class="modal fade" id="modalEditProdi<?= $r['id_prodi'] ?>"><div class="modal-dialog"><div class="modal-content"><form method="POST">
        <div class="modal-header border-0"><h5 class="modal-title fw-bold">Edit Prodi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><input type="hidden" name="id" value="<?= $r['id_prodi'] ?>">
            <div class="mb-3"><label>Kode</label><input type="text" name="kode_prodi" class="form-control" value="<?= $r['kode_prodi'] ?>" required></div>
            <div class="mb-3"><label>Nama Prodi</label><input type="text" name="nama_prodi" class="form-control" value="<?= $r['nama_prodi'] ?>" required></div>
            <div class="mb-3"><label>Jenjang</label><select name="jenjang" class="form-select">
                <option <?php if($r['jenjang']=='D3') echo 'selected'; ?>>D3</option><option <?php if($r['jenjang']=='S1') echo 'selected'; ?>>S1</option><option <?php if($r['jenjang']=='S2') echo 'selected'; ?>>S2</option>
            </select></div>
        </div>
        <div class="modal-footer border-0"><button class="btn btn-primary btn-add w-100" name="update_prodi">Simpan Perubahan</button></div>
    </form></div></div></div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function hapus(tipe, id) {
            Swal.fire({
                title: 'Yakin hapus data ini?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0b1a30',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "ruang.php?hapus_" + tipe + "=" + id + "&tab=" + tipe;
                }
            })
        }

        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        if(status == 'sukses_tambah') Swal.fire('Berhasil!', 'Data baru telah disimpan.', 'success');
        if(status == 'sukses_edit') Swal.fire('Tersimpan!', 'Perubahan data berhasil disimpan.', 'success');
        if(status == 'sukses_hapus') Swal.fire('Terhapus!', 'Data telah dihapus.', 'success');
        
        if(status) {
            const tab = urlParams.get('tab') || 'ruang';
            window.history.replaceState(null, null, window.location.pathname + "?tab=" + tab);
        }
    </script>
</body>
</html>