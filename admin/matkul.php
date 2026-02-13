<?php
session_start();
include '../config/database.php';

// Cek Login Admin
if ($_SESSION['status'] != "login" || $_SESSION['role'] != "Admin") {
    header("location:../auth/login.php?pesan=belum_login");
    exit();
}

// 1. LOGIC PENCARIAN
$keyword = "";
if (isset($_POST['cari'])) {
    $keyword = $_POST['keyword'];
    $query_str = "SELECT * FROM mata_kuliah WHERE nama_mk LIKE '%$keyword%' OR kode_mk LIKE '%$keyword%' ORDER BY semester ASC, nama_mk ASC";
} else {
    $query_str = "SELECT * FROM mata_kuliah ORDER BY semester ASC, nama_mk ASC";
}

// 2. LOGIC TAMBAH DATA
if (isset($_POST['tambah'])) {
    $kode = $_POST['kode_mk'];
    $nama = $_POST['nama_mk'];
    $sks  = $_POST['sks'];
    $sem  = $_POST['semester'];
    $jenis= $_POST['jenis'];

    // Cek Kode MK Kembar
    $cek = mysqli_query($koneksi, "SELECT kode_mk FROM mata_kuliah WHERE kode_mk='$kode'");
    if(mysqli_num_rows($cek) > 0) {
        header("location:matkul.php?status=gagal_kode");
    } else {
        $simpan = mysqli_query($koneksi, "INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester, jenis) VALUES ('$kode', '$nama', '$sks', '$sem', '$jenis')");
        if($simpan) header("location:matkul.php?status=sukses_tambah");
        else header("location:matkul.php?status=gagal");
    }
}

// 3. LOGIC UPDATE DATA
if (isset($_POST['update'])) {
    $id   = $_POST['id'];
    $kode = $_POST['kode_mk'];
    $nama = $_POST['nama_mk'];
    $sks  = $_POST['sks'];
    $sem  = $_POST['semester'];
    $jenis= $_POST['jenis'];

    $update = mysqli_query($koneksi, "UPDATE mata_kuliah SET kode_mk='$kode', nama_mk='$nama', sks='$sks', semester='$sem', jenis='$jenis' WHERE id_mk='$id'");
    
    if($update) header("location:matkul.php?status=sukses_edit");
    else header("location:matkul.php?status=gagal");
}

// 4. LOGIC HAPUS DATA (FIX FOREIGN KEY)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // A. Hapus Data PLOTING (Cucu) yang terkait MK ini
    // Cari dulu pengampu yang ngajar MK ini
    $q_pengampu = mysqli_query($koneksi, "SELECT id_pengampu FROM pengampu WHERE id_mk='$id'");
    while($row_p = mysqli_fetch_assoc($q_pengampu)) {
        $id_p = $row_p['id_pengampu'];
        mysqli_query($koneksi, "DELETE FROM ploting_mengajar WHERE id_pengampu='$id_p'");
    }

    // B. Hapus Data PENGAMPU (Anak)
    mysqli_query($koneksi, "DELETE FROM pengampu WHERE id_mk='$id'");

    // C. Hapus MATA KULIAH (Induk)
    $hapus = mysqli_query($koneksi, "DELETE FROM mata_kuliah WHERE id_mk='$id'");
    
    if($hapus) header("location:matkul.php?status=sukses_hapus");
    else header("location:matkul.php?status=gagal");
}

// --- AMBIL DATA KE ARRAY DULU (Agar Modal bisa ditaruh di luar tabel) ---
$data_matkul = [];
$query = mysqli_query($koneksi, $query_str);
while($row = mysqli_fetch_assoc($query)) {
    $data_matkul[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Kuliah - Minara College</title>
    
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

        .card-table { background: #fff; border: none; border-radius: 15px; padding: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.03); overflow: hidden; border-top: 4px solid var(--minara-gold); transition: all 0.3s; }
        /* CSS FIX: Hapus transform scale */
        .table tbody tr { transition: background-color 0.2s; border-left: 3px solid transparent; }
        .table tbody tr:hover { background-color: #fcfcfc; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-left-color: var(--minara-gold); }
        
        .table-responsive { padding: 20px; padding-bottom: 40px; }
        .table thead th { font-family: 'Poppins', sans-serif; font-weight: 600; color: #8898aa; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; border-bottom: 2px solid #f1f3f5; padding-bottom: 15px; }
        .table tbody td { vertical-align: middle; padding: 18px 10px; font-size: 0.95rem; color: #525f7f; border-bottom: 1px solid #f1f3f5; }

        .mk-icon { width: 40px; height: 40px; border-radius: 10px; background: rgba(11, 26, 48, 0.05); color: var(--minara-navy); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; margin-right: 15px; }
        
        .search-input { border-radius: 50px; border: 1px solid #e9ecef; padding: 10px 20px; font-size: 0.9rem; width: 250px; background: #fcfcfc; transition: all 0.3s; }
        .search-input:focus { border-color: var(--minara-navy); outline: none; background: #fff; width: 280px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }

        .btn-add { background: var(--minara-navy); color: var(--minara-gold); font-weight: 600; border-radius: 50px; padding: 10px 25px; border: none; transition: all 0.3s; box-shadow: 0 4px 6px rgba(11, 26, 48, 0.1); }
        .btn-add:hover { background: #16345e; color: #fff; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(11, 26, 48, 0.2); }

        .btn-action { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: none; transition: 0.2s; }
        .btn-edit { background: #fff3cd; color: #856404; }
        .btn-edit:hover { background: var(--minara-gold); color: #fff; }
        .btn-delete { background: #f8d7da; color: #721c24; }
        .btn-delete:hover { background: #dc3545; color: #fff; }
        
        .animate-up { opacity: 0; animation: fadeInUp 0.6s ease-out forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .delay-2 { animation-delay: 0.2s; }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-brand">
            <div class="logo-frame">
                <img src="../assets/img/minara_logo.png" class="logo-img" alt="Minara Logo">
            </div>
        </div>
        
        <div class="mt-3 px-2 pb-5">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link" href="dosen.php"><i class="bi bi-people-fill"></i><span>Data Dosen</span></a></li>
                <li class="nav-item"><a class="nav-link active" href="matkul.php"><i class="bi bi-book-half"></i><span>Mata Kuliah</span></a></li>
                <li class="nav-item"><a class="nav-link" href="ruang.php"><i class="bi bi-building-fill"></i><span>Ruang & Kelas</span></a></li>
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
                <h2 class="page-title">Master Mata Kuliah</h2>
                <p class="text-muted m-0 small">Kelola data kurikulum dan mata kuliah.</p>
            </div>
            
            <div class="d-flex gap-3">
                <form method="POST">
                    <div class="input-group">
                        <input type="text" name="keyword" class="search-input" placeholder="Cari kode atau nama MK..." value="<?php echo $keyword; ?>">
                        <button type="submit" name="cari" style="display: none;"></button>
                    </div>
                </form>

                <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg me-2"></i> Tambah Data
                </button>
            </div>
        </div>

        <div class="card-table animate-up delay-2">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">KODE MK</th>
                            <th>NAMA MATA KULIAH</th>
                            <th class="text-center">SKS</th>
                            <th class="text-center">SEMESTER</th>
                            <th class="text-center">JENIS</th>
                            <th class="text-end pe-4">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data_matkul as $row): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-light text-dark border font-monospace px-3 py-2">
                                    <?php echo $row['kode_mk']; ?>
                                </span>
                            </td>
                            
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="mk-icon">
                                        <i class="bi bi-book"></i>
                                    </div>
                                    <div class="fw-bold text-dark"><?php echo $row['nama_mk']; ?></div>
                                </div>
                            </td>
                            
                            <td class="text-center fw-bold text-secondary"><?php echo $row['sks']; ?></td>
                            <td class="text-center text-muted">Sem. <?php echo $row['semester']; ?></td>
                            
                            <td class="text-center">
                                <?php if($row['jenis'] == 'Wajib') { ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">Wajib</span>
                                <?php } else { ?>
                                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3">Pilihan</span>
                                <?php } ?>
                            </td>
                            
                            <td class="text-end pe-4">
                                <button class="btn btn-action btn-edit me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $row['id_mk']; ?>">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <a href="javascript:void(0);" onclick="konfirmasiHapus(<?php echo $row['id_mk']; ?>);" class="btn btn-action btn-delete">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php if(empty($data_matkul)) { ?>
                    <div class="text-center py-5 text-muted">Data mata kuliah tidak ditemukan.</div>
                <?php } ?>
            </div>
        </div>

    </main>

    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Tambah Mata Kuliah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label small fw-bold">Kode Mata Kuliah</label><input type="text" name="kode_mk" class="form-control" placeholder="Contoh: TI101" required></div>
                        <div class="mb-3"><label class="form-label small fw-bold">Nama Mata Kuliah</label><input type="text" name="nama_mk" class="form-control" placeholder="Contoh: Algoritma Pemrograman" required></div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label small fw-bold">Jumlah SKS</label><input type="number" name="sks" class="form-control" placeholder="1-6" required></div>
                            <div class="col-6 mb-3"><label class="form-label small fw-bold">Semester</label><input type="number" name="semester" class="form-control" placeholder="1-8" required></div>
                        </div>
                        <div class="mb-3"><label class="form-label small fw-bold">Jenis MK</label>
                            <select name="jenis" class="form-select">
                                <option value="Wajib">Wajib</option>
                                <option value="Pilihan">Pilihan</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah" class="btn btn-primary" style="background: var(--minara-navy); border:none;">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php foreach($data_matkul as $row): ?>
    <div class="modal fade" id="modalEdit<?php echo $row['id_mk']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Edit Mata Kuliah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?php echo $row['id_mk']; ?>">
                        <div class="mb-3"><label class="form-label small fw-bold">Kode Mata Kuliah</label><input type="text" name="kode_mk" class="form-control" value="<?php echo $row['kode_mk']; ?>" required></div>
                        <div class="mb-3"><label class="form-label small fw-bold">Nama Mata Kuliah</label><input type="text" name="nama_mk" class="form-control" value="<?php echo $row['nama_mk']; ?>" required></div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label small fw-bold">Jumlah SKS</label><input type="number" name="sks" class="form-control" value="<?php echo $row['sks']; ?>" required></div>
                            <div class="col-6 mb-3"><label class="form-label small fw-bold">Semester</label><input type="number" name="semester" class="form-control" value="<?php echo $row['semester']; ?>" required></div>
                        </div>
                        <div class="mb-3"><label class="form-label small fw-bold">Jenis MK</label>
                            <select name="jenis" class="form-select">
                                <option value="Wajib" <?php if($row['jenis']=='Wajib') echo 'selected'; ?>>Wajib</option>
                                <option value="Pilihan" <?php if($row['jenis']=='Pilihan') echo 'selected'; ?>>Pilihan</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="update" class="btn btn-primary" style="background: var(--minara-navy); border:none;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function konfirmasiHapus(id) {
            Swal.fire({
                title: 'Yakin hapus data?',
                text: "Data mata kuliah akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0b1a30',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "matkul.php?hapus=" + id;
                }
            })
        }

        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        if (status == 'sukses_tambah') Swal.fire('Berhasil!', 'Mata Kuliah baru ditambahkan.', 'success');
        if (status == 'sukses_edit') Swal.fire('Tersimpan!', 'Data Mata Kuliah diperbarui.', 'success');
        if (status == 'sukses_hapus') Swal.fire('Terhapus!', 'Mata Kuliah telah dihapus.', 'success');
        if (status == 'gagal_kode') Swal.fire('Gagal!', 'Kode Mata Kuliah sudah ada.', 'error');
        if (status == 'gagal') Swal.fire('Gagal!', 'Terjadi kesalahan sistem.', 'error');
        
        if (status) window.history.replaceState(null, null, window.location.pathname);
    </script>

</body>
</html>