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
    $query_str = "SELECT * FROM dosen WHERE nama_dosen LIKE '%$keyword%' OR nidn LIKE '%$keyword%' ORDER BY nama_dosen ASC";
} else {
    $query_str = "SELECT * FROM dosen ORDER BY nama_dosen ASC";
}

// 2. LOGIC TAMBAH DATA
if (isset($_POST['tambah'])) {
    $nidn = $_POST['nidn'];
    $nama = $_POST['nama_dosen'];
    $gelar = $_POST['gelar'];
    $email = $_POST['email'];
    $hp = $_POST['no_hp'];
    $status = $_POST['status'];

    // Cek NIDN Kembar
    $cek = mysqli_query($koneksi, "SELECT nidn FROM dosen WHERE nidn='$nidn'");
    if(mysqli_num_rows($cek) > 0) {
        header("location:dosen.php?status=gagal_nidn");
    } else {
        // Simpan Dosen
        mysqli_query($koneksi, "INSERT INTO dosen (nidn, nama_dosen, gelar, email, no_hp, status) VALUES ('$nidn', '$nama', '$gelar', '$email', '$hp', '$status')");
        
        // Buat Akun Otomatis (Pass = NIDN)
        $pass = md5($nidn);
        mysqli_query($koneksi, "INSERT INTO user (username, password, role) VALUES ('$nidn', '$pass', 'Dosen')");
        
        header("location:dosen.php?status=sukses_tambah");
    }
}

// 3. LOGIC UPDATE DATA
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nidn = $_POST['nidn'];
    $nama = $_POST['nama_dosen'];
    $gelar = $_POST['gelar'];
    $email = $_POST['email'];
    $hp = $_POST['no_hp'];
    $status = $_POST['status'];

    // Update Dosen
    mysqli_query($koneksi, "UPDATE dosen SET nidn='$nidn', nama_dosen='$nama', gelar='$gelar', email='$email', no_hp='$hp', status='$status' WHERE id_dosen='$id'");
    
    header("location:dosen.php?status=sukses_edit");
}

// 4. LOGIC HAPUS DATA (FIX FOREIGN KEY ERROR)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // A. Ambil NIDN dulu buat hapus akun User nanti
    $cek_dosen = mysqli_query($koneksi, "SELECT nidn FROM dosen WHERE id_dosen='$id'");
    $data_dosen_hapus = mysqli_fetch_assoc($cek_dosen);
    $nidn_hapus = $data_dosen_hapus['nidn'];

    // B. Hapus Data PLOTING MENGAJAR (Cucu)
    // Cari id_pengampu yang terkait dosen ini
    $q_pengampu = mysqli_query($koneksi, "SELECT id_pengampu FROM pengampu WHERE id_dosen='$id'");
    while($row_p = mysqli_fetch_assoc($q_pengampu)) {
        $id_p = $row_p['id_pengampu'];
        mysqli_query($koneksi, "DELETE FROM ploting_mengajar WHERE id_pengampu='$id_p'");
    }

    // C. Hapus Data PENGAMPU (Anak 1)
    mysqli_query($koneksi, "DELETE FROM pengampu WHERE id_dosen='$id'");

    // D. Hapus Data BEBAN MENGAJAR (Anak 2)
    mysqli_query($koneksi, "DELETE FROM beban_mengajar WHERE id_dosen='$id'");

    // E. Hapus Akun Login di Tabel USER
    mysqli_query($koneksi, "DELETE FROM user WHERE username='$nidn_hapus'");

    // F. Akhirnya... Hapus Data DOSEN (Induk)
    $hapus = mysqli_query($koneksi, "DELETE FROM dosen WHERE id_dosen='$id'");

    if($hapus) header("location:dosen.php?status=sukses_hapus");
    else header("location:dosen.php?status=gagal");
}

// --- AMBIL DATA KE ARRAY DULU (Agar Modal bisa ditaruh di luar tabel) ---
$data_dosen = [];
$query = mysqli_query($koneksi, $query_str);
while($row = mysqli_fetch_assoc($query)) {
    $data_dosen[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen - Minara College</title>
    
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
        .nav-link i { margin-right: 20px; font-size: 1.25rem; color: #ced4da; width: 25px; text-align: center; }
        .nav-link:hover { color: var(--minara-navy); background-color: #f6f9fc; }
        .nav-link:hover i { color: var(--minara-gold); }
        .nav-link.active { background-color: var(--minara-navy); color: #fff !important; box-shadow: 0 5px 15px rgba(11, 26, 48, 0.15); }
        .nav-link.active i { color: var(--minara-gold) !important; }

        .main-content { margin-left: 280px; padding: 40px; }
        .page-title { font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--minara-navy); font-size: 1.75rem; }

        .card-table { background: #fff; border: none; border-radius: 15px; padding: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.03); overflow: hidden; border-top: 4px solid var(--minara-gold); transition: all 0.3s; }
        .table tbody tr { transition: all 0.2s ease-in-out; border-left: 3px solid transparent; }
        .table tbody tr:hover { background-color: #fcfcfc; transform: scale(1.002); box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-left-color: var(--minara-gold); z-index: 10; position: relative; }
        .table-responsive { padding: 20px; padding-bottom: 40px; }
        .table thead th { font-family: 'Poppins', sans-serif; font-weight: 600; color: #8898aa; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; border-bottom: 2px solid #f1f3f5; padding-bottom: 15px; }
        .table tbody td { vertical-align: middle; padding: 20px 10px; font-size: 0.95rem; color: #525f7f; border-bottom: 1px solid #f1f3f5; }

        .avatar-circle { width: 40px; height: 40px; border-radius: 50%; background: #e9ecef; color: var(--minara-navy); display: flex; align-items: center; justify-content: center; font-weight: 700; font-family: 'Poppins'; margin-right: 15px; font-size: 1rem; transition: transform 0.3s; }
        .table tbody tr:hover .avatar-circle { transform: scale(1.15); background: var(--minara-navy); color: var(--minara-gold); box-shadow: 0 5px 10px rgba(11, 26, 48, 0.2); }
        
        .search-input { border-radius: 50px; border: 1px solid #e9ecef; padding: 10px 20px; font-size: 0.9rem; width: 250px; background: #fcfcfc; transition: all 0.3s; }
        .search-input:focus { border-color: var(--minara-navy); outline: none; background: #fff; width: 280px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }

        .btn-add { background: var(--minara-navy); color: var(--minara-gold); font-weight: 600; border-radius: 50px; padding: 10px 25px; border: none; transition: all 0.3s; box-shadow: 0 4px 6px rgba(11, 26, 48, 0.1); }
        .btn-add:hover { background: #16345e; color: #fff; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(11, 26, 48, 0.2); }

        .btn-action { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: none; transition: 0.2s; }
        .btn-edit { background: #fff3cd; color: #856404; }
        .btn-edit:hover { background: var(--minara-gold); color: #fff; transform: rotate(15deg); }
        .btn-delete { background: #f8d7da; color: #721c24; }
        .btn-delete:hover { background: #dc3545; color: #fff; transform: rotate(-15deg); }
        
        .animate-up { opacity: 0; animation: fadeInUp 0.6s ease-out forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .delay-2 { animation-delay: 0.2s; }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-brand"><div class="logo-frame"><img src="../assets/img/minara_logo.png" class="logo-img" alt="Minara Logo"></div></div>
        <div class="mt-3 px-2 pb-5">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link active" href="dosen.php"><i class="bi bi-people-fill"></i><span>Data Dosen</span></a></li>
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
        
        <div class="d-flex justify-content-between align-items-center mb-4 animate-up">
            <div>
                <h2 class="page-title">Master Data Dosen</h2>
                <p class="text-muted m-0 small">Kelola data dan akun pengajar Minara College.</p>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <form method="POST" action="">
                    <div class="input-group">
                        <input type="text" name="keyword" class="search-input" placeholder="Cari nama atau NIDN..." value="<?php echo $keyword; ?>">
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
                            <th class="ps-4">NAMA LENGKAP</th>
                            <th>NIDN</th>
                            <th>GELAR</th>
                            <th>STATUS</th>
                            <th>KONTAK</th>
                            <th class="text-end pe-4">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data_dosen as $row): 
                            $inisial = strtoupper(substr($row['nama_dosen'], 0, 1));
                        ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle"><?php echo $inisial; ?></div>
                                    <div class="fw-bold text-dark"><?php echo $row['nama_dosen']; ?></div>
                                </div>
                            </td>
                            
                            <td class="fw-bold text-secondary font-monospace"><?php echo $row['nidn']; ?></td>
                            <td><span class="badge bg-light text-dark border rounded-pill px-3"><?php echo $row['gelar']; ?></span></td>
                            
                            <td>
                                <?php if($row['status'] == 'Tetap') { ?>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3"><i class="bi bi-check-circle-fill me-1"></i> Tetap</span>
                                <?php } else { ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3"><i class="bi bi-clock-history me-1"></i> Kontrak</span>
                                <?php } ?>
                            </td>
                            
                            <td>
                                <div class="d-flex flex-column">
                                    <small class="text-muted mb-1"><i class="bi bi-envelope text-primary me-2"></i><?php echo $row['email']; ?></small>
                                    <small class="text-muted"><i class="bi bi-whatsapp text-success me-2"></i><?php echo $row['no_hp']; ?></small>
                                </div>
                            </td>
                            
                            <td class="text-end pe-4">
                                <button class="btn btn-action btn-edit me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $row['id_dosen']; ?>">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <a href="javascript:void(0);" onclick="konfirmasiHapus(<?php echo $row['id_dosen']; ?>);" class="btn btn-action btn-delete">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <?php if(empty($data_dosen)) { ?>
                    <div class="text-center py-5">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" width="80" class="mb-3 opacity-50">
                        <p class="text-muted">Data tidak ditemukan.</p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </main>

    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Tambah Dosen Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="alert alert-info small py-2 mb-3"><i class="bi bi-info-circle-fill me-1"></i> Akun login dibuat otomatis (User/Pass = NIDN).</div>
                        <div class="mb-3"><label class="form-label small fw-bold">NIDN</label><input type="text" name="nidn" class="form-control" placeholder="12345678" required></div>
                        <div class="mb-3"><label class="form-label small fw-bold">Nama Lengkap</label><input type="text" name="nama_dosen" class="form-control" placeholder="Contoh: Budi Santoso" required></div>
                        <div class="mb-3"><label class="form-label small fw-bold">Gelar Akademik</label><input type="text" name="gelar" class="form-control" placeholder="Contoh: M.Kom" required></div>
                        <div class="mb-3"><label class="form-label small fw-bold">Status Kepegawaian</label>
                            <select name="status" class="form-select">
                                <option value="Tetap">Dosen Tetap</option>
                                <option value="Tidak Tetap">Dosen Tidak Tetap</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold">Email</label><input type="email" name="email" class="form-control" placeholder="email@minara.ac.id"></div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold">No. WhatsApp/HP</label><input type="text" name="no_hp" class="form-control" placeholder="0812..."></div>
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

    <?php foreach($data_dosen as $row): ?>
    <div class="modal fade" id="modalEdit<?php echo $row['id_dosen']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Perbarui Data Dosen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?php echo $row['id_dosen']; ?>">
                        <div class="mb-3"><label class="form-label small fw-bold">NIDN</label><input type="text" name="nidn" class="form-control" value="<?php echo $row['nidn']; ?>" required></div>
                        <div class="mb-3"><label class="form-label small fw-bold">Nama Lengkap</label><input type="text" name="nama_dosen" class="form-control" value="<?php echo $row['nama_dosen']; ?>" required></div>
                        <div class="mb-3"><label class="form-label small fw-bold">Gelar Akademik</label><input type="text" name="gelar" class="form-control" value="<?php echo $row['gelar']; ?>" required></div>
                        <div class="mb-3"><label class="form-label small fw-bold">Status Kepegawaian</label>
                            <select name="status" class="form-select">
                                <option value="Tetap" <?php if($row['status'] == 'Tetap') echo 'selected'; ?>>Dosen Tetap</option>
                                <option value="Tidak Tetap" <?php if($row['status'] == 'Tidak Tetap') echo 'selected'; ?>>Dosen Tidak Tetap</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold">Email</label><input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>"></div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold">No. WhatsApp/HP</label><input type="text" name="no_hp" class="form-control" value="<?php echo $row['no_hp']; ?>"></div>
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
                text: "Data dan akun login akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0b1a30',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus Data!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "dosen.php?hapus=" + id;
                }
            })
        }

        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        if (status == 'sukses_tambah') Swal.fire('Berhasil!', 'Data Dosen berhasil ditambahkan.', 'success');
        if (status == 'sukses_edit') Swal.fire('Tersimpan!', 'Perubahan data berhasil disimpan.', 'success');
        if (status == 'sukses_hapus') Swal.fire('Terhapus!', 'Data Dosen telah dihapus.', 'success');
        if (status == 'gagal_nidn') Swal.fire('Gagal!', 'NIDN sudah terdaftar.', 'error');
        if (status == 'gagal') Swal.fire('Gagal!', 'Terjadi kesalahan sistem.', 'error');
        
        if (status) window.history.replaceState(null, null, window.location.pathname);
    </script>
</body>
</html>