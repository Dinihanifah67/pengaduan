<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman: Hanya yang sudah login bisa akses
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../index.php?pesan=belum_login");
    exit();
}

// Ambil data admin dari session
$id_admin   = $_SESSION['id_user'] ?? 0; 
$nama_admin = $_SESSION['nama_lengkap'] ?? 'Admin';

// --- LOG AKTIVITAS: Membuka Halaman ---
// Memastikan nama tabel sesuai screenshot: log_aktivitass
mysqli_query($koneksi, "INSERT INTO log_aktivitass (id_user, nama_user, aksi) VALUES ('$id_admin', '$nama_admin', 'Membuka halaman Manajemen User')");

// --- 1. PROSES TAMBAH USER ---
if (isset($_POST['simpan_user'])) {
    $id_user  = mysqli_real_escape_string($koneksi, $_POST['id_user']); 
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];
    $telp     = mysqli_real_escape_string($koneksi, $_POST['telp']);
    
    // Perbaikan Logika: Jika bukan perannya, isi dengan string NULL (tanpa kutip di query nanti)
    $nisn  = ($role == 'siswa') ? "'" . mysqli_real_escape_string($koneksi, $_POST['nisn']) . "'" : "NULL";
    $kelas = ($role == 'siswa') ? "'" . mysqli_real_escape_string($koneksi, $_POST['kelas']) . "'" : "NULL";
    $nip   = ($role == 'guru') ? "'" . mysqli_real_escape_string($koneksi, $_POST['nip']) . "'" : "NULL";
    $mapel = ($role == 'guru') ? "'" . mysqli_real_escape_string($koneksi, $_POST['mapel']) . "'" : "NULL";

    // Eksekusi Query
    $query = "INSERT INTO users (id_user, nama_lengkap, username, password, role, nisn, kelas, nip, mapel, telp) 
              VALUES ('$id_user', '$nama', '$username', '$password', '$role', $nisn, $kelas, $nip, $mapel, '$telp')";
    
    if (mysqli_query($koneksi, $query)) {
        mysqli_query($koneksi, "INSERT INTO log_aktivitass (id_user, nama_user, aksi) VALUES ('$id_admin', '$nama_admin', 'Menambahkan user baru: $nama ($role)')");
        echo "<script>window.location.href='user.php?pesan=berhasil';</script>";
        exit();
    } else {
        // Tambahkan ini untuk melihat error jika masih gagal
        die("Error Database: " . mysqli_error($koneksi));
    }
}

// --- 2. PROSES UPDATE USER ---
if (isset($_POST['update_user'])) {
    $id_edit  = mysqli_real_escape_string($koneksi, $_POST['id_user']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $role     = $_POST['role'];
    $telp     = mysqli_real_escape_string($koneksi, $_POST['telp']);
    $pw_baru  = $_POST['password_baru'];

    $nisn  = ($role == 'siswa') ? mysqli_real_escape_string($koneksi, $_POST['nisn']) : NULL;
    $kelas = ($role == 'siswa') ? mysqli_real_escape_string($koneksi, $_POST['kelas']) : NULL;
    $nip   = ($role == 'guru') ? mysqli_real_escape_string($koneksi, $_POST['nip']) : NULL;
    $mapel = ($role == 'guru') ? mysqli_real_escape_string($koneksi, $_POST['mapel']) : NULL;

    if (!empty($pw_baru)) {
        $hash_pw = password_hash($pw_baru, PASSWORD_DEFAULT);
        $query = "UPDATE users SET nama_lengkap='$nama', username='$username', password='$hash_pw', role='$role', nisn='$nisn', kelas='$kelas', nip='$nip', mapel='$mapel', telp='$telp' WHERE id_user='$id_edit'";
    } else {
        $query = "UPDATE users SET nama_lengkap='$nama', username='$username', role='$role', nisn='$nisn', kelas='$kelas', nip='$nip', mapel='$mapel', telp='$telp' WHERE id_user='$id_edit'";
    }
    
    if (mysqli_query($koneksi, $query)) {
        mysqli_query($koneksi, "INSERT INTO log_aktivitass (id_user, nama_user, aksi) VALUES ('$id_admin', '$nama_admin', 'Mengubah data user: $nama')");
        header("Location: user.php?pesan=diperbarui");
        exit();
    }
}

// --- 3. PROSES IMPORT CSV ---
if (isset($_POST['import_user'])) {
    $file = $_FILES['file_excel']['tmp_name'];
    $handle = fopen($file, "r");
    $row_count = 0;
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        $row_count++;
        if($row_count == 1) continue; 

        $nama_imp = mysqli_real_escape_string($koneksi, $data[0]);
        $user_imp = mysqli_real_escape_string($koneksi, $data[1]);
        $pass_imp = password_hash($data[2], PASSWORD_DEFAULT);
        $role_imp = strtolower($data[3]);
        $id_val   = mysqli_real_escape_string($koneksi, $data[4]);
        $extra    = mysqli_real_escape_string($koneksi, $data[5]);
        $telp_imp = mysqli_real_escape_string($koneksi, $data[6]);

        $nisn_imp  = ($role_imp == 'siswa') ? $id_val : NULL;
        $kelas_imp = ($role_imp == 'siswa') ? $extra : NULL;
        $nip_imp   = ($role_imp == 'guru') ? $id_val : NULL;
        $mapel_imp = ($role_imp == 'guru') ? $extra : NULL;

        mysqli_query($koneksi, "INSERT INTO users (nama_lengkap, username, password, role, nisn, kelas, nip, mapel, telp) 
                               VALUES ('$nama_imp', '$user_imp', '$pass_imp', '$role_imp', '$nisn_imp', '$kelas_imp', '$nip_imp', '$mapel_imp', '$telp_imp')");
    }
    mysqli_query($koneksi, "INSERT INTO log_aktivitass (id_user, nama_user, aksi) VALUES ('$id_admin', '$nama_admin', 'Melakukan import massal data user via CSV')");
    header("Location: user.php?pesan=import_berhasil");
    exit();
}

// --- 4. PROSES HAPUS USER ---
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $cek = mysqli_query($koneksi, "SELECT nama_lengkap FROM users WHERE id_user='$id'");
    $d = mysqli_fetch_array($cek);
    
    if ($d) {
        $nama_hapus = $d['nama_lengkap'];
        if(mysqli_query($koneksi, "DELETE FROM users WHERE id_user='$id'")){
            mysqli_query($koneksi, "INSERT INTO log_aktivitass (id_user, nama_user, aksi) VALUES ('$id_admin', '$nama_admin', 'Menghapus user: $nama_hapus')");
            header("Location: user.php?pesan=terhapus");
            exit();
        }
    }
}

$q_siswa = mysqli_query($koneksi, "SELECT * FROM users WHERE role='siswa'");
$total_siswa = mysqli_num_rows($q_siswa);
$q_guru = mysqli_query($koneksi, "SELECT * FROM users WHERE role='guru'");
$total_guru = mysqli_num_rows($q_guru);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User | Admin Sarpras</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary: #4a7c76; 
            --accent: #fbc02d;  
            --bg-body: #f1f5f9;
            --white: #ffffff;
            --sidebar-color: #3d6661;
            --text-muted: #64748b;
            --danger: #ef4444;
            --success: #10b981;
            --sidebar-width: 280px;
            --radius-xl: 24px;
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg-body); 
            display: flex;
            color: #1e293b;
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--sidebar-color);
            color: white;
            position: fixed;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            box-shadow: 10px 0 30px rgba(0,0,0,0.05);
        }

        .sidebar-brand { padding: 40px 30px; display: flex; align-items: center; gap: 12px; }
        .sidebar-brand img { width: 40px; height: 40px; border-radius: 50%; border: 2px solid var(--accent); background: white; padding: 2px; }
        .sidebar-brand h3 { font-size: 18px; font-weight: 800; letter-spacing: -0.5px; }
        .sidebar-brand span { color: var(--accent); }

        .sidebar-menu { list-style: none; padding: 10px 20px; flex-grow: 1; }
        .sidebar-menu li { margin-bottom: 8px; }
        .sidebar-menu li a {
            display: flex; align-items: center; padding: 14px 18px; color: rgba(255,255,255,0.7);
            text-decoration: none; transition: all 0.3s ease; font-size: 14px; font-weight: 600; border-radius: 14px;
        }
        .sidebar-menu li a i { width: 25px; font-size: 16px; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background: var(--accent); color: #4d431d; padding-left: 25px; }

        .sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .logout-card { background: rgba(239, 68, 68, 0.2); padding: 12px; border-radius: 16px; display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; color: #ffb3b3; font-weight: 700; font-size: 13px; transition: 0.3s; }
        .logout-card:hover { background: var(--danger); color: white; }

        .main-content { 
            margin-left: var(--sidebar-width); 
            width: calc(100% - var(--sidebar-width)); 
            padding: 40px 50px; 
        }

        .page-header { 
            background: linear-gradient(135deg, var(--primary), #63a39b);
            padding: 40px;
            border-radius: var(--radius-xl);
            color: white;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 20px 40px rgba(74, 124, 118, 0.2);
        }

        .page-header h2 { font-size: 32px; font-weight: 800; }
        .page-header p { opacity: 0.85; font-size: 15px; margin-top: 8px; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .stat-card { background: var(--white); padding: 25px; border-radius: var(--radius-xl); display: flex; align-items: center; gap: 20px; box-shadow: var(--shadow-sm); border: 1px solid rgba(226, 232, 240, 0.5); }
        .stat-icon { width: 60px; height: 60px; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .stat-info h4 { font-size: 13px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; }
        .stat-info h2 { font-size: 28px; font-weight: 800; margin-top: 4px; }

        .action-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; gap: 20px; }
        .search-container { position: relative; flex-grow: 1; max-width: 400px; }
        .search-container input { width: 100%; padding: 15px 15px 15px 45px; border-radius: 16px; border: 1px solid #e2e8f0; font-family: inherit; outline: none; transition: 0.3s; background: white; box-shadow: var(--shadow-sm); }
        .search-container i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }

        .content-card { background: var(--white); border-radius: var(--radius-xl); box-shadow: 0 10px 30px rgba(0,0,0,0.03); padding: 30px; border: 1px solid rgba(226, 232, 240, 0.8); }
        .table-modern { width: 100%; border-collapse: collapse; }
        .table-modern thead th { padding: 20px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted); letter-spacing: 1px; border-bottom: 2px solid #f8fafc; }
        .table-modern tbody td { padding: 22px 20px; font-size: 14px; border-bottom: 1px solid #f8fafc; vertical-align: middle; }
        .table-modern tbody tr:hover { background-color: #fcfdfe; }

        .btn-group { display: flex; gap: 12px; }
        .btn-add { padding: 14px 24px; border-radius: 16px; border: none; font-weight: 700; font-size: 14px; cursor: pointer; display: flex; align-items: center; gap: 10px; transition: 0.3s; box-shadow: var(--shadow-sm); }
        .btn-primary { background: var(--primary); color: white; }
        .btn-success { background: var(--success); color: white; }
        .btn-add:hover { transform: translateY(-3px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); filter: brightness(1.1); }

        .badge-role { font-size: 11px; font-weight: 800; padding: 8px 14px; border-radius: 10px; text-transform: uppercase; display: inline-block; }
        .badge-siswa { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .badge-guru { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        .btn-action { width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center; border-radius: 12px; text-decoration: none; transition: 0.2s; margin: 0 4px; }
        .btn-edit { background: #f1f5f9; color: var(--primary); }
        .btn-delete { background: #fff1f2; color: var(--danger); }
        .btn-edit:hover { background: var(--primary); color: white; }
        .btn-delete:hover { background: var(--danger); color: white; }

        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(8px); justify-content: center; align-items: center; padding: 20px; }
        .modal-content { background: white; padding: 45px; border-radius: 30px; width: 500px; position: relative; max-height: 90vh; overflow-y: auto; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 10px; color: #334155; }
        .form-control { width: 100%; padding: 14px 18px; border-radius: 14px; border: 1px solid #e2e8f0; font-family: inherit; font-size: 14px; transition: 0.3s; background: #f8fafc; }
        .form-control:focus { background: white; border-color: var(--primary); outline: none; box-shadow: 0 0 0 4px rgba(74, 124, 118, 0.1); }
        
        .btn-submit { width: 100%; background: var(--accent); color: #4d431d; border: none; padding: 16px; border-radius: 16px; font-weight: 800; font-size: 15px; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(251, 192, 45, 0.3); }

        .hidden { display: none; }

        .password-container {
    position: relative;
}
.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: var(--text-muted);
}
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
            <li class="active"><a href="user.php"><i class="fa-solid fa-user-gear"></i> Manajemen User</a></li>
            <li><a href="manajemen_sarana.php"><i class="fa-solid fa-cubes"></i> Manajemen Sarana</a></li>
            <li><a href="laporan_export.php"><i class="fa-solid fa-file-export"></i> Cetak Laporan</a></li>
            <li><a href="log_aktivitas.php"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Aktivitas</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="login.php" class="logout-card">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar Sistem
            </a>
        </div>
    </aside>

    <div class="main-content">
        <div class="page-header">
            <div>
                <h2>Manajemen User</h2>
                <p>Kelola data akun Siswa dan Guru agar akses sistem tetap terkendali.</p>
            </div>
            <div class="btn-group">
               
                <button class="btn-add btn-primary" onclick="openModal()">
                    <i class="fa-solid fa-plus"></i> Tambah User
                </button>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;"><i class="fa-solid fa-user-graduate"></i></div>
                <div class="stat-info"><h4>Total Siswa</h4><h2><?= $total_siswa ?></h2></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;"><i class="fa-solid fa-chalkboard-user"></i></div>
                <div class="stat-info"><h4>Guru/Staff</h4><h2><?= $total_guru ?></h2></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;"><i class="fa-solid fa-users-viewfinder"></i></div>
                <div class="stat-info"><h4>Aktif Sistem</h4><h2><?= $total_siswa + $total_guru ?></h2></div>
            </div>
        </div>

        <div class="action-bar">
            <div class="search-container">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari nama, username, atau ID...">
            </div>
        </div>

        <div class="content-card">
            <table class="table-modern" id="userTable">
                <thead>
                    <tr>
                        <th>Identitas User</th>
                        <th>Detail Akun</th>
                        <th>Level Akses</th>
                        <th>Update Terakhir</th> 
                        <th style="text-align: center;">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $data_users = mysqli_query($koneksi, "SELECT * FROM users ORDER BY updated_at DESC");
                    while($row = mysqli_fetch_assoc($data_users)) : 
                    ?>
                    <tr>
                        <td>
                            <div style="font-weight: 800; color: #1e293b; font-size: 15px;"><?= $row['nama_lengkap']; ?></div>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">ID: <?= $row['id_user']; ?> | <?= $row['username']; ?></div>
                        </td>
                        <td>
                            <?php if($row['role'] == 'siswa'): ?>
                                <div style="font-size: 13px;"><i class="fa-solid fa-id-card" style="color: #3b82f6; width: 20px;"></i> <b><?= $row['nisn']; ?></b></div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-left: 20px;">Kelas: <?= $row['kelas'] ?? '-'; ?></div>
                            <?php else: ?>
                                <div style="font-size: 13px;"><i class="fa-solid fa-id-badge" style="color: #e11d48; width: 20px;"></i> <b><?= $row['nip']; ?></b></div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-left: 20px;">Mapel: <?= $row['mapel'] ?? '-'; ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge-role <?= ($row['role'] == 'siswa') ? 'badge-siswa' : 'badge-guru'; ?>">
                                <?= $row['role'] == 'siswa' ? '🎓 Siswa' : '👨‍🏫 Guru/Staff'; ?>
                            </span>
                        </td>
                        <td>
                            <?php if(!empty($row['updated_at']) && $row['updated_at'] != '0000-00-00 00:00:00'): ?>
                                <div style="color: var(--success); font-weight: 700; font-size: 12px;">
                                    <i class="fa-solid fa-calendar-check"></i> <?= date('d M Y', strtotime($row['updated_at'])); ?>
                                </div>
                                <div style="font-size: 11px; color: var(--text-muted);">Pukul <?= date('H:i', strtotime($row['updated_at'])); ?></div>
                            <?php else: ?>
                                <span style="color: var(--text-muted); font-style: italic; font-size: 12px;">Belum diperbarui</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: center;">
                            <a href="javascript:void(0)" onclick='openEditModal(<?= json_encode($row); ?>)' class="btn-action btn-edit"><i class="fa-solid fa-pen"></i></a>
                            <a href="javascript:void(0)" onclick="confirmDelete(<?= $row['id_user']; ?>)" class="btn-action btn-delete"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal" id="userModal">
        <div class="modal-content">
            <h3 style="margin-bottom: 25px; font-weight: 800; color: var(--primary);">Registrasi Akun Baru</h3>
            <form action="" method="POST">
                <div class="form-group"><label>ID User / NIK</label><input type="number" name="id_user" class="form-control" required placeholder="Masukkan ID numerik"></div>
                <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" required></div>
                <div class="form-group">
                    <label>Tipe Pengguna</label>
                    <select name="role" id="roleSelect" class="form-control" onchange="handleRoleChange()">
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru / Staff</option>
                    </select>
                </div>
                <div id="field_siswa">
                    <div class="form-group"><label>NISN</label><input type="number" name="nisn" class="form-control"></div>
                    <div class="form-group"><label>Kelas</label><input type="text" name="kelas" class="form-control"></div>
                </div>
                <div id="field_guru" class="hidden">
                    <div class="form-group"><label>NIP</label><input type="number" name="nip" class="form-control"></div>
                    <div class="form-group"><label>Mata Pelajaran</label><input type="text" name="mapel" class="form-control"></div>
                </div>
                <div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" required></div>
               <div class="form-group">
    <label>Password</label>
    <div class="password-container">
        <input type="password" name="password" id="pass_tambah" class="form-control" required>
        <i class="fa-solid fa-eye toggle-password" onclick="togglePass('pass_tambah', this)"></i>
    </div>
</div>
                <div class="form-group"><label>No. Telepon</label><input type="text" name="telp" class="form-control" required></div>
                <button type="submit" name="simpan_user" class="btn-submit">DAFTARKAN USER </button>
                <button type="button" onclick="closeModal()" style="width:100%; background:none; border:none; margin-top:15px; cursor:pointer;">Batal</button>
            </form>
        </div>
    </div>

    <div class="modal" id="editModal">
        <div class="modal-content">
            <h3 style="margin-bottom: 25px; font-weight: 800; color: var(--primary);">Perbarui Data Akun</h3>
            <form action="" method="POST">
                <input type="hidden" name="id_user" id="edit_id">
                <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" id="edit_nama" class="form-control" required></div>
                <div class="form-group">
                    <label>Tipe Pengguna</label>
                    <select name="role" id="edit_role" class="form-control" onchange="handleRoleEditChange()">
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru / Staff</option>
                    </select>
                </div>
                <div id="edit_field_siswa">
                    <div class="form-group"><label>NISN</label><input type="number" name="nisn" id="edit_nisn" class="form-control"></div>
                    <div class="form-group"><label>Kelas</label><input type="text" name="kelas" id="edit_kelas" class="form-control"></div>
                </div>
                <div id="edit_field_guru" class="hidden">
                    <div class="form-group"><label>NIP</label><input type="number" name="nip" id="edit_nip" class="form-control"></div>
                    <div class="form-group"><label>Mata Pelajaran</label><input type="text" name="mapel" id="edit_mapel" class="form-control"></div>
                </div>
                <div class="form-group"><label>Username</label><input type="text" name="username" id="edit_username" class="form-control" required></div>
                <div class="form-group"><label>No. Telepon</label><input type="text" name="telp" id="edit_telp" class="form-control" required></div>
                <div class="form-group">
    <label>Password Baru (Opsional)</label>
    <div class="password-container">
        <input type="password" name="password_baru" id="pass_edit" class="form-control">
        <i class="fa-solid fa-eye toggle-password" onclick="togglePass('pass_edit', this)"></i>
    </div>
</div>
                <button type="submit" name="update_user" class="btn-submit" style="background: var(--primary); color: white;">SIMPAN PERUBAHAN 💾</button>
                <button type="button" onclick="document.getElementById('editModal').style.display='none'" style="width:100%; background:none; border:none; margin-top:15px; cursor:pointer;">Batal</button>
            </form>
        </div>
    </div>

    <div class="modal" id="importModal">
        <div class="modal-content">
            <h3 style="margin-bottom: 20px; font-weight: 800; color: var(--success);">Import Data Massal</h3>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Pilih File CSV</label>
                    <input type="file" name="file_excel" class="form-control" accept=".csv" required>
                </div>
                <button type="submit" name="import_user" class="btn-submit" style="background: var(--success); color: white;">MULAI IMPORT 🚀</button>
                <button type="button" onclick="document.getElementById('importModal').style.display='none'" style="width:100%; background:none; border:none; margin-top:10px; cursor:pointer;">Batal</button>
            </form>
        </div>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const pesan = urlParams.get('pesan');
        if (pesan) {
            let title = "", text = "", icon = "";
            switch(pesan) {
                case 'berhasil': title = "Sukses!"; text = "User baru berhasil ditambahkan."; icon = "success"; break;
                case 'diperbarui': title = "Berhasil!"; text = "Data user telah diperbarui."; icon = "success"; break;
                case 'terhapus': title = "Dihapus!"; text = "Akun user telah dihapus."; icon = "info"; break;
                case 'import_berhasil': title = "Import Sukses!"; text = "Data massal berhasil diunggah."; icon = "success"; break;
            }
            if (title) Swal.fire({ title, text, icon, confirmButtonColor: '#4a7c76' });
            window.history.replaceState({}, document.title, window.location.pathname);
        }

        function searchTable() {
            let filter = document.getElementById("searchInput").value.toLowerCase();
            let rows = document.querySelectorAll("#userTable tbody tr");
            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? "" : "none";
            });
        }

        function openModal() { document.getElementById('userModal').style.display = 'flex'; }
        function closeModal() { document.getElementById('userModal').style.display = 'none'; }
        
        function handleRoleChange() {
            const role = document.getElementById('roleSelect').value;
            document.getElementById('field_siswa').classList.toggle('hidden', role !== 'siswa');
            document.getElementById('field_guru').classList.toggle('hidden', role !== 'guru');
        }

        function openEditModal(data) {
            document.getElementById('editModal').style.display = 'flex';
            document.getElementById('edit_id').value = data.id_user;
            document.getElementById('edit_nama').value = data.nama_lengkap;
            document.getElementById('edit_username').value = data.username;
            document.getElementById('edit_role').value = data.role;
            document.getElementById('edit_telp').value = data.telp;
            document.getElementById('edit_nisn').value = data.nisn || '';
            document.getElementById('edit_kelas').value = data.kelas || '';
            document.getElementById('edit_nip').value = data.nip || '';
            document.getElementById('edit_mapel').value = data.mapel || '';
            handleRoleEditChange();
        }

        function handleRoleEditChange() {
            const role = document.getElementById('edit_role').value;
            document.getElementById('edit_field_siswa').classList.toggle('hidden', role !== 'siswa');
            document.getElementById('edit_field_guru').classList.toggle('hidden', role !== 'guru');
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus User?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) window.location.href = `?hapus=${id}`;
            })
        }

        window.onclick = function(e) { 
            if (e.target.className === 'modal') e.target.style.display = 'none'; 
        }

        function togglePass(inputId, icon) {
    const passwordInput = document.getElementById(inputId);
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
    </script>
</body>
</html>