<?php
session_start();
include '../config/database.php';

if ($_SESSION['status'] != "login" || $_SESSION['role'] != "Admin") {
    header("location:../auth/login.php?pesan=belum_login");
    exit();
}

if (isset($_POST['tambah'])) {
    $hari = $_POST['hari'];
    $mulai = $_POST['jam_mulai'];
    $selesai = $_POST['jam_selesai'];
    $ruang = $_POST['id_ruang'];

    $simpan = mysqli_query($koneksi, "INSERT INTO jadwal (hari, jam_mulai, jam_selesai, id_ruang) VALUES ('$hari', '$mulai', '$selesai', '$ruang')");
    
    if($simpan) header("location:jadwal.php?status=sukses_tambah");
    else header("location:jadwal.php?status=gagal");
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $hari = $_POST['hari'];
    $mulai = $_POST['jam_mulai'];
    $selesai = $_POST['jam_selesai'];
    $ruang = $_POST['id_ruang'];

    $update = mysqli_query($koneksi, "UPDATE jadwal SET hari='$hari', jam_mulai='$mulai', jam_selesai='$selesai', id_ruang='$ruang' WHERE id_jadwal='$id'");
    
    if($update) header("location:jadwal.php?status=sukses_edit");
    else header("location:jadwal.php?status=gagal");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $hapus = mysqli_query($koneksi, "DELETE FROM jadwal WHERE id_jadwal='$id'");
    
    if($hapus) header("location:jadwal.php?status=sukses_hapus");
    else header("location:jadwal.php?status=gagal");
}

$data_jadwal = [];
$q = mysqli_query($koneksi, "SELECT j.*, r.nama_ruang, l.nama_lokasi 
                             FROM jadwal j 
                             JOIN ruang_kelas r ON j.id_ruang = r.id_ruang
                             LEFT JOIN lokasi_mengajar l ON r.id_lokasi = l.id_lokasi
                             ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), j.jam_mulai ASC");
while($r = mysqli_fetch_assoc($q)) { $data_jadwal[] = $r; }

$data_ruang = [];
$q_ruang = mysqli_query($koneksi, "SELECT * FROM ruang_kelas ORDER BY nama_ruang ASC");
while($r = mysqli_fetch_assoc($q_ruang)) { $data_ruang[] = $r; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Perkuliahan - Minara College</title>
    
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

        .card-table { background: #fff; border: none; border-radius: 15px; padding: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.03); overflow: hidden; border-top: 4px solid var(--minara-gold); }
        .table tbody tr { transition: all 0.2s; border-left: 3px solid transparent; }
        .table tbody tr:hover { background-color: #fcfcfc; border-left-color: var(--minara-gold); }
        .table thead th { font-family: 'Poppins', sans-serif; font-weight: 600; color: #8898aa; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; border-bottom: 2px solid #f1f3f5; padding: 20px; }
        .table tbody td { padding: 18px 20px; border-bottom: 1px solid #f1f3f5; color: #525f7f; vertical-align: middle; }
        
        .animate-up { animation: fadeUp 0.6s ease-out forwards; opacity: 0; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .btn-add { background: var(--minara-navy); color: var(--minara-gold); border-radius: 50px; font-weight: 600; border: none; padding: 8px 20px; transition: 0.3s; }
        .btn-add:hover { background: #16345e; color: #fff; transform: translateY(-2px); }
        
        .badge-day { min-width: 80px; text-align: center; }
        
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
                <li class="nav-item"><a class="nav-link" href="ruang.php"><i class="bi bi-building-fill"></i><span>Ruang & Kelas</span></a></li>
                <li class="nav-item"><a class="nav-link active" href="jadwal.php"><i class="bi bi-calendar-week"></i><span>Jadwal Perkuliahan</span></a></li>
                <li class="nav-item"><a class="nav-link" href="plotting.php"><i class="bi bi-diagram-3-fill"></i><span>Ploting Pengajar</span></a></li>
                <li class="nav-item"><a class="nav-link" href="monitoring.php"><i class="bi bi-speedometer2"></i><span>Monitoring Beban</span></a></li>
                <li class="nav-item mt-5 pt-3 mx-2 border-top"><a class="nav-link text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-left text-danger"></i><span>Keluar</span></a></li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-4 animate-up">
            <div>
                <h2 class="page-title">Master Jadwal Perkuliahan</h2>
                <p class="text-muted m-0 small">Atur slot waktu dan penggunaan ruangan.</p>
            </div>
            
            <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg me-2"></i> Buat Slot
            </button>
        </div>

        <div class="card-table animate-up">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">HARI</th>
                            <th>WAKTU</th>
                            <th>RUANGAN</th>
                            <th>LOKASI</th>
                            <th class="text-end pe-4">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data_jadwal as $r): ?>
                        <tr>
                            <td class="ps-4">
                                <?php 
                                    $bg = 'bg-secondary';
                                    if($r['hari']=='Senin') $bg='bg-primary';
                                    elseif($r['hari']=='Selasa') $bg='bg-info';
                                    elseif($r['hari']=='Rabu') $bg='bg-success';
                                    elseif($r['hari']=='Kamis') $bg='bg-warning';
                                    elseif($r['hari']=='Jumat') $bg='bg-danger';
                                ?>
                                <span class="badge <?=$bg?> bg-opacity-10 text-dark border badge-day"><?= $r['hari'] ?></span>
                            </td>
                            <td class="fw-bold text-dark">
                                <i class="bi bi-clock me-2 text-muted"></i>
                                <?= date('H:i', strtotime($r['jam_mulai'])) ?> - <?= date('H:i', strtotime($r['jam_selesai'])) ?>
                            </td>
                            <td class="fw-bold text-primary"><?= $r['nama_ruang'] ?></td>
                            <td><span class="text-muted small"><i class="bi bi-geo-alt-fill me-1"></i> <?= $r['nama_lokasi'] ?></span></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm-action btn-edit" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $r['id_jadwal'] ?>"><i class="bi bi-pencil"></i></button>
                                <a href="javascript:void(0)" onclick="hapus(<?= $r['id_jadwal'] ?>)" class="btn btn-sm-action btn-del"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($data_jadwal)) { ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada slot jadwal yang dibuat.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <div class="modal fade" id="modalTambah"><div class="modal-dialog"><div class="modal-content"><form method="POST">
        <div class="modal-header border-0"><h5 class="modal-title fw-bold">Buat Slot Jadwal Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label>Pilih Hari</label>
                <select name="hari" class="form-select" required>
                    <option value="">-- Pilih Hari --</option>
                    <option>Senin</option><option>Selasa</option><option>Rabu</option><option>Kamis</option><option>Jumat</option><option>Sabtu</option>
                </select>
            </div>
            <div class="row">
                <div class="col-6 mb-3"><label>Jam Mulai</label><input type="time" name="jam_mulai" class="form-control" required></div>
                <div class="col-6 mb-3"><label>Jam Selesai</label><input type="time" name="jam_selesai" class="form-control" required></div>
            </div>
            <div class="mb-3"><label>Ruangan</label>
                <select name="id_ruang" class="form-select" required>
                    <option value="">-- Pilih Ruang --</option>
                    <?php foreach($data_ruang as $ruang): ?>
                        <option value="<?= $ruang['id_ruang'] ?>"><?= $ruang['nama_ruang'] ?> (Kaps: <?= $ruang['kapasitas'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="modal-footer border-0"><button class="btn btn-primary btn-add w-100" name="tambah">Simpan Jadwal</button></div>
    </form></div></div></div>

    <?php foreach($data_jadwal as $j): ?>
    <div class="modal fade" id="modalEdit<?= $j['id_jadwal'] ?>"><div class="modal-dialog"><div class="modal-content"><form method="POST">
        <div class="modal-header border-0"><h5 class="modal-title fw-bold">Edit Jadwal</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <input type="hidden" name="id" value="<?= $j['id_jadwal'] ?>">
            <div class="mb-3"><label>Pilih Hari</label>
                <select name="hari" class="form-select" required>
                    <?php 
                    $hari_arr = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                    foreach($hari_arr as $h) {
                        $sel = ($j['hari'] == $h) ? 'selected' : '';
                        echo "<option $sel>$h</option>";
                    } ?>
                </select>
            </div>
            <div class="row">
                <div class="col-6 mb-3"><label>Jam Mulai</label><input type="time" name="jam_mulai" class="form-control" value="<?= $j['jam_mulai'] ?>" required></div>
                <div class="col-6 mb-3"><label>Jam Selesai</label><input type="time" name="jam_selesai" class="form-control" value="<?= $j['jam_selesai'] ?>" required></div>
            </div>
            <div class="mb-3"><label>Ruangan</label>
                <select name="id_ruang" class="form-select" required>
                    <?php foreach($data_ruang as $ruang): 
                        $sel = ($ruang['id_ruang'] == $j['id_ruang']) ? 'selected' : ''; ?>
                        <option value="<?= $ruang['id_ruang'] ?>" <?= $sel ?>><?= $ruang['nama_ruang'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="modal-footer border-0"><button class="btn btn-primary btn-add w-100" name="update">Simpan Perubahan</button></div>
    </form></div></div></div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function hapus(id) {
            Swal.fire({
                title: 'Hapus Jadwal?',
                text: "Slot waktu ini akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0b1a30',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "jadwal.php?hapus=" + id;
                }
            })
        }

        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        if(status == 'sukses_tambah') Swal.fire('Berhasil!', 'Slot jadwal baru dibuat.', 'success');
        if(status == 'sukses_edit') Swal.fire('Tersimpan!', 'Jadwal berhasil diperbarui.', 'success');
        if(status == 'sukses_hapus') Swal.fire('Terhapus!', 'Jadwal telah dihapus.', 'success');
        
        if(status) window.history.replaceState(null, null, window.location.pathname);
    </script>
</body>
</html>