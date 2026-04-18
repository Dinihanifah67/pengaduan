<?php
session_start(); 
include 'koneksi.php';

// Ambil nama admin dari session
$nama_admin = $_SESSION['nama_lengkap'] ?? 'Admin';

// --- LOG AKTIVITAS: Membuka Halaman ---
mysqli_query($koneksi, "INSERT INTO log_aktivitass (nama_user, aksi) VALUES ('$nama_admin', 'Membuka halaman Manajemen Sarana')");

// ==========================================
// LOGIKA PEMROSESAN DATA (CRUD) - TETAP ASLI
// ==========================================

if(isset($_POST['aksi']) && $_POST['aksi'] == 'tambah'){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_sarana']);
    $query = "INSERT INTO kategori (nama_kategori) VALUES ('$nama')";
    if(mysqli_query($koneksi, $query)){
        mysqli_query($koneksi, "INSERT INTO log_aktivitass (nama_user, aksi) VALUES ('$nama_admin', 'Menambah kategori sarana baru: $nama')");
        header("Location: manajemen_sarana.php?status=sukses&msg=Data berhasil ditambah");
        exit();
    }
}

if(isset($_POST['aksi']) && $_POST['aksi'] == 'edit'){
    $id = $_POST['id_kategori'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_sarana']);
    $query = "UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori='$id'";
    if(mysqli_query($koneksi, $query)){
        mysqli_query($koneksi, "INSERT INTO log_aktivitass (nama_user, aksi) VALUES ('$nama_admin', 'Mengubah kategori sarana menjadi: $nama')");
        header("Location: manajemen_sarana.php?status=sukses&msg=Data berhasil diperbarui");
        exit();
    }
}

if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $cek = mysqli_query($koneksi, "SELECT nama_kategori FROM kategori WHERE id_kategori='$id'");
    $d_cek = mysqli_fetch_array($cek);
    $nama_lama = $d_cek['nama_kategori'] ?? '';
    
    if(mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori='$id'")){
        mysqli_query($koneksi, "INSERT INTO log_aktivitass (nama_user, aksi) VALUES ('$nama_admin', 'Menghapus kategori sarana: $nama_lama')");
        header("Location: manajemen_sarana.php?status=sukses&msg=Data berhasil dihapus");
        exit();
    }
}

$keyword = "";
$condition = "";
if(isset($_POST['search'])){
    $keyword = mysqli_real_escape_string($koneksi, $_POST['keyword']);
    $condition = " WHERE nama_kategori LIKE '%$keyword%' ";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Sarana | Admin Smartcis</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        /* CSS ASLI ANDA UNTUK SIDEBAR TETAP DIBAWAH */
        :root {
            --primary: #4a7c76; 
            --accent: #fbc02d;  
            --bg-body: #f4f7f6;
            --white: #ffffff;
            --sidebar-color: #3d6661;
            --text-muted: #64748b;
            --danger: #ef4444;
            --sidebar-width: 280px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); display: flex; min-height: 100vh; }

        /* --- SIDEBAR ASLI ANDA (TIDAK BERUBAH) --- */
        .sidebar { width: var(--sidebar-width); height: 100vh; background-color: var(--sidebar-color); color: white; position: fixed; display: flex; flex-direction: column; z-index: 1000; }
        .sidebar-brand { padding: 40px 30px; display: flex; align-items: center; gap: 12px; }
        .sidebar-brand img { width: 40px; height: 40px; border-radius: 50%; border: 2px solid var(--accent); background: white; padding: 2px; }
        .sidebar-brand h3 { font-size: 18px; font-weight: 800; }
        .sidebar-brand span { color: var(--accent); }
        .sidebar-menu { list-style: none; padding: 10px 20px; flex-grow: 1; }
        .sidebar-menu li { margin-bottom: 8px; }
        .sidebar-menu li a { display: flex; align-items: center; padding: 14px 18px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 14px; font-weight: 600; border-radius: 14px; }
        .sidebar-menu li a i { width: 25px; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background: var(--accent); color: #4d431d; }
        .sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .logout-card { background: rgba(239, 68, 68, 0.2); padding: 12px; border-radius: 16px; display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; color: #ffb3b3; font-weight: 700; font-size: 13px; }

        /* --- PERUBAHAN TAMPILAN ISI (MAIN CONTENT) AGAR SEPERTI GAMBAR --- */
        .main-content { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 40px; }

        /* Header Banner Hijau */
        .header-banner { 
            background-color: #5b8c85; padding: 35px; border-radius: 25px; 
            color: white; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 10px 20px rgba(91, 140, 133, 0.2);
        }
        .header-banner h2 { font-size: 28px; font-weight: 800; }
        .header-banner p { opacity: 0.9; font-size: 14px; }
        
        .btn-tambah-top { 
            background: rgba(255,255,255,0.2); color: white; padding: 12px 24px; 
            border-radius: 12px; text-decoration: none; font-weight: 700; 
            border: 1px solid rgba(255,255,255,0.3); transition: 0.3s;
        }
        .btn-tambah-top:hover { background: white; color: #5b8c85; }

        /* Row Statistik */
        .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-item { background: white; padding: 20px; border-radius: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
        .stat-icon { width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .stat-text h4 { font-size: 11px; color: #95a5a6; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-text p { font-size: 20px; font-weight: 800; color: #333; }

        /* Search Bar Modern */
        .search-container { 
            background: white; border-radius: 15px; padding: 5px 20px; 
            display: flex; align-items: center; width: 350px; margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }
        .search-container i { color: #ccc; margin-right: 10px; }
        .search-container input { border: none; padding: 12px 0; outline: none; width: 100%; font-weight: 600; font-family: inherit; }

        /* Tabel Card Style */
        .card-table { background: white; border-radius: 25px; padding: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .table-modern { width: 100%; border-collapse: collapse; }
        .table-modern th { text-align: left; padding: 15px; font-size: 11px; text-transform: uppercase; color: #95a5a6; border-bottom: 1px solid #f1f1f1; }
        .table-modern td { padding: 20px 15px; border-bottom: 1px solid #f9f9f9; }

        .info-cell .title { font-weight: 800; color: #333; display: block; }
        .info-cell .subtitle { font-size: 11px; color: #95a5a6; }
        
        .badge-cat { background: #f0f7f6; color: #5b8c85; padding: 6px 12px; border-radius: 10px; font-size: 11px; font-weight: 800; }

        /* Tombol Aksi Bulat */
        .action-group { display: flex; gap: 8px; justify-content: flex-end; }
        .btn-circle { width: 35px; height: 35px; border-radius: 10px; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.3s; text-decoration: none; }
        .btn-edit-clr { background: #f1f2f6; color: #5b8c85; }
        .btn-del-clr { background: #fff1f0; color: #e84118; }

        /* Modal Overlay */
        .modal-overlay { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
        .modal-overlay:target { display: flex; }
        .modal-box { background: white; padding: 30px; border-radius: 25px; width: 400px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .btn-modal-save { background: #5b8c85; color: white; border: none; width: 100%; padding: 14px; border-radius: 12px; font-weight: 700; cursor: pointer; margin-top: 15px; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="smk.png" alt="Logo">
            <h3>Admin<span>Smartcis</span></h3>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
            <li><a href="pengaduan.php"><i class="fa-solid fa-clipboard-list"></i> Verifikasi Laporan</a></li>
            <li><a href="riwayat_tanggapan.php"><i class="fa-solid fa-history"></i> Riwayat Tanggapan</a></li>
            <li><a href="user.php"><i class="fa-solid fa-user-gear"></i> Manajemen User</a></li>
            <li class="active"><a href="manajemen_sarana.php"><i class="fa-solid fa-cubes"></i> Manajemen Sarana</a></li>
            <li><a href="laporan_export.php"><i class="fa-solid fa-file-export"></i> Cetak Laporan</a></li>
            <li><a href="log_aktivitas.php"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Aktivitas</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="login.php" class="logout-card">
                <i class="fa-solid fa-sign-out-alt"></i> Keluar Sistem
            </a>
        </div>
    </aside>
    
    <div class="main-content">
        <div class="header-banner">
            <div>
                <h2>Manajemen Sarana</h2>
                <p>Kelola data kategori sarana dan prasarana sekolah secara terorganisir.</p>
            </div>
            <a href="#modal-tambah" class="btn-tambah-top">+ Tambah Kategori</a>
        </div>

        <div class="stats-row">
            <div class="stat-item">
                <div class="stat-icon" style="background: #e1f5fe; color: #03a9f4;"><i class="fa-solid fa-layer-group"></i></div>
                <div class="stat-text">
                    <h4>Total Kategori</h4>
                    <p><?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kategori")); ?></p>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon" style="background: #fff9db; color: #f59f00;"><i class="fa-solid fa-user-shield"></i></div>
                <div class="stat-text">
                    <h4>Petugas Aktif</h4>
                    <p>1</p>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon" style="background: #ebfbee; color: #40c057;"><i class="fa-solid fa-check-circle"></i></div>
                <div class="stat-text">
                    <h4>Status Sistem</h4>
                    <p>Online</p>
                </div>
            </div>
        </div>

    <form action="" method="POST" class="search-container">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input type="text" name="keyword" placeholder="Cari nama kategori..." value="<?php echo htmlspecialchars($keyword); ?>">
    <input type="hidden" name="search">
    
    <?php if($keyword !== ""): ?>
        <a href="manajemen_sarana.php" style="margin-left: 10px; text-decoration: none; color: #e84118; font-size: 11px; font-weight: 800; text-transform: uppercase;">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
    <?php endif; ?>
</form>

        <div class="card-table">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Identitas Kategori</th>
                        <th>Detail Informasi</th>
                        <th>Tipe</th>
                        <th style="text-align: right;">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query_tampil = mysqli_query($koneksi, "SELECT * FROM kategori $condition ORDER BY id_kategori DESC");
                    if(mysqli_num_rows($query_tampil) > 0) {
                        while($d = mysqli_fetch_array($query_tampil)){
                    ?>
                    <tr>
                        <td>
                            <div class="info-cell">
                                <span class="title"><?php echo $d['nama_kategori']; ?></span>
                                <span class="subtitle">ID: <?php echo $d['id_kategori']; ?> | Master Data</span>
                            </div>
                        </td>
                        <td>
                            <div class="info-cell">
                                <span class="title" style="font-size: 13px;">Sarana Sekolah</span>
                                <span class="subtitle">Prasarana Umum</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge-cat">KATEGORI</span>
                        </td>
                        <td>
                            <div class="action-group">
                                <a href="#edit-<?php echo $d['id_kategori']; ?>" class="btn-circle btn-edit-clr"><i class="fa-solid fa-pen"></i></a>
                                <button onclick="confirmDelete('manajemen_sarana.php?hapus=<?php echo $d['id_kategori']; ?>')" class="btn-circle btn-del-clr"><i class="fa-solid fa-trash"></i></button>
                            </div>

                            <div id="edit-<?php echo $d['id_kategori']; ?>" class="modal-overlay">
                                <div class="modal-box">
                                    <h3 style="margin-bottom: 20px; font-weight: 800;">Edit Kategori</h3>
                                    <form action="manajemen_sarana.php" method="POST">
                                        <input type="hidden" name="id_kategori" value="<?php echo $d['id_kategori']; ?>">
                                        <div class="form-group" style="margin-bottom: 15px;">
                                            <label style="display:block; font-size: 12px; font-weight: 700; margin-bottom: 5px; color: #666;">Nama Kategori</label>
                                            <input type="text" name="nama_sarana" value="<?php echo $d['nama_kategori']; ?>" style="width: 100%; padding: 12px; border: 2px solid #f1f1f1; border-radius: 10px; outline: none;" required>
                                        </div>
                                        <div style="display: flex; gap: 10px;">
                                            <a href="#" style="flex:1; padding: 12px; background: #eee; border-radius: 10px; text-decoration: none; color: #666; text-align: center; font-weight: 700;">Batal</a>
                                            <button type="submit" name="aksi" value="edit" class="btn-modal-save" style="flex:1; margin-top:0;">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center; padding: 40px; color: #999;'>Data tidak ditemukan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="modal-tambah" class="modal-overlay">
        <div class="modal-box">
            <h3 style="margin-bottom: 20px; font-weight: 800;">Tambah Kategori</h3>
            <form action="manajemen_sarana.php" method="POST">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display:block; font-size: 12px; font-weight: 700; margin-bottom: 5px; color: #666;">Nama Kategori Baru</label>
                    <input type="text" name="nama_sarana" placeholder="Contoh: Ruang Lab" style="width: 100%; padding: 12px; border: 2px solid #f1f1f1; border-radius: 10px; outline: none;" required>
                </div>
                <div style="display: flex; gap: 10px;">
                    <a href="#" style="flex:1; padding: 12px; background: #eee; border-radius: 10px; text-decoration: none; color: #666; text-align: center; font-weight: 700;">Batal</a>
                    <button type="submit" name="aksi" value="tambah" class="btn-modal-save" style="flex:1; margin-top:0;">Simpan</button>
                </div>
            </form>
        </div>
    </div>

   <script>
    // SweetAlert dan Logika Konfirmasi Tetap Sama
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('status') && urlParams.get('status') === 'sukses') {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: urlParams.get('msg'),
            showConfirmButton: false,
            timer: 2000
        });
        window.history.replaceState({}, document.title, "manajemen_sarana.php");
    }

    function confirmDelete(url) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data ini akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e84118',
            cancelButtonColor: '#95a5a6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
</script>
</body>
</html>