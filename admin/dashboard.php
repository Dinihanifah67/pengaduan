<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman: Hanya yang sudah login bisa akses
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../index.php?pesan=belum_login");
    exit();
}

// --- LOGIKA AMBIL DATA STATISTIK ---
$q_pengaduan = mysqli_query($koneksi, "SELECT * FROM data_pengaduan");
$total_pengaduan = ($q_pengaduan) ? mysqli_num_rows($q_pengaduan) : 0;

$q_pending = mysqli_query($koneksi, "SELECT * FROM data_pengaduan WHERE status='0' OR status='proses'");
$pending_laporan = ($q_pending) ? mysqli_num_rows($q_pending) : 0;

$q_user = mysqli_query($koneksi, "SELECT * FROM users");
$total_user = ($q_user) ? mysqli_num_rows($q_user) : 0;

$q_sarana = mysqli_query($koneksi, "SELECT * FROM kategori");
$total_sarana = ($q_sarana) ? mysqli_num_rows($q_sarana) : 0;

$recent_reports = mysqli_query($koneksi, "SELECT * FROM data_pengaduan ORDER BY id_pengaduan DESC LIMIT 5");

// --- TAMBAHAN LOG AKTIVITAS ---
$nama_admin = $_SESSION['nama_lengkap'] ?? 'Admin';
mysqli_query($koneksi, "INSERT INTO log_aktivitass (nama_user, aksi) VALUES ('$nama_admin', 'Membuka Dashboard Admin untuk memantau ringkasan sarpras')");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Sarpras</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary: #4a7c76; 
            --accent: #fbc02d;  
            --bg-body: #f4f7f6;
            --white: #ffffff;
            --sidebar-color: #3d6661;
            --text-muted: #64748b;
            --danger: #ef4444;
            --warning: #f59e0b;
            --success: #10b981;
            --sidebar-width: 280px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); display: flex; color: #1e293b; min-height: 100vh; }

        /* --- SIDEBAR (Tetap Sesuai Request) --- */
        .sidebar { width: var(--sidebar-width); height: 100vh; background-color: var(--sidebar-color); color: white; position: fixed; display: flex; flex-direction: column; z-index: 1000; box-shadow: 10px 0 30px rgba(0,0,0,0.05); }
        .sidebar-brand { padding: 40px 30px; display: flex; align-items: center; gap: 12px; }
        .sidebar-brand img { width: 40px; height: 40px; border-radius: 50%; border: 2px solid var(--accent); background: white; padding: 2px; }
        .sidebar-brand h3 { font-size: 18px; font-weight: 800; letter-spacing: -0.5px; }
        .sidebar-brand span { color: var(--accent); }
        .sidebar-menu { list-style: none; padding: 10px 20px; flex-grow: 1; }
        .sidebar-menu li { margin-bottom: 8px; }
        .sidebar-menu li a { display: flex; align-items: center; padding: 14px 18px; color: rgba(255,255,255,0.7); text-decoration: none; transition: all 0.3s ease; font-size: 14px; font-weight: 600; border-radius: 14px; }
        .sidebar-menu li a i { width: 25px; font-size: 16px; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background: var(--accent); color: #4d431d; }
        .sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .logout-card { background: rgba(239, 68, 68, 0.2); padding: 12px; border-radius: 16px; display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; color: #ffb3b3; font-weight: 700; font-size: 13px; transition: 0.3s; }
        .logout-card:hover { background: var(--danger); color: white; }

        /* --- MAIN CONTENT (NAIK LEVEL) --- */
        .main-content { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 40px 50px; }
        
        .welcome-box { 
            background: linear-gradient(135deg, var(--primary), #63a39b);
            padding: 35px;
            border-radius: 30px;
            color: white;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(74, 124, 118, 0.2);
        }
        .welcome-box::after {
            content: '🏢';
            position: absolute;
            right: -20px;
            bottom: -20px;
            font-size: 150px;
            opacity: 0.1;
            transform: rotate(-15deg);
        }
        .welcome-box h2 { font-size: 32px; font-weight: 800; margin-bottom: 8px; }
        .welcome-box p { opacity: 0.9; font-weight: 500; font-size: 16px; }

        /* --- STATS GRID --- */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px; }
        .stat-card { 
            background: white; 
            padding: 25px; 
            border-radius: 24px; 
            display: flex; 
            flex-direction: column;
            gap: 15px; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 10px 20px rgba(0,0,0,0.02);
            position: relative;
        }
        .stat-card:hover { transform: translateY(-10px); box-shadow: 0 20px 30px rgba(0,0,0,0.08); }
        
        .stat-icon { 
            width: 50px; height: 50px; border-radius: 14px; 
            display: flex; align-items: center; justify-content: center; 
            font-size: 20px; 
        }
        .stat-info h4 { font-size: 28px; font-weight: 800; color: #1e293b; letter-spacing: -1px; }
        .stat-info p { font-size: 13px; color: var(--text-muted); font-weight: 700; margin-bottom: 5px; }

        .icon-blue { background: #eef2ff; color: #4f46e5; }
        .icon-yellow { background: #fffbeb; color: #d97706; }
        .icon-purple { background: #f5f3ff; color: #7c3aed; }
        .icon-green { background: #ecfdf5; color: #059669; }

        /* --- TABLE AREA --- */
        .content-card { 
            background: var(--white); 
            border-radius: 30px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.03); 
            padding: 35px; 
            border: 1px solid #f1f5f9; 
        }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .card-header h3 { font-size: 20px; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 12px; }
        .card-header h3 i { color: var(--accent); }
        
        .simple-table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
        .simple-table th { text-align: left; padding: 10px 20px; font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; font-weight: 800; }
        .simple-table td { padding: 20px; font-size: 14px; background: #fff; transition: 0.3s; }
        .simple-table tr td:first-child { border-radius: 16px 0 0 16px; border-left: 1px solid #f1f5f9; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; }
        .simple-table tr td:last-child { border-radius: 0 16px 16px 0; border-right: 1px solid #f1f5f9; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; }
        .simple-table tr:hover td { background: #f8fafc; border-color: var(--primary); }
        
        .badge-status { 
            padding: 6px 14px; border-radius: 10px; font-size: 11px; font-weight: 800; 
            display: inline-flex; align-items: center; gap: 6px;
        }
        .badge-status::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        
        .status-0 { background: #fff1f2; color: #e11d48; }
        .status-proses { background: #fffbeb; color: #d97706; }
        .status-selesai { background: #f0fdf4; color: #16a34a; }

        .pelapor-info { font-weight: 700; color: #1e293b; display: block; }
        .pelapor-nik { font-size: 12px; color: var(--text-muted); font-weight: 500; }

/* --- MEDIA QUERIES (F12 MAGIC) --- */
        @media (max-width: 1024px) {
            .main-content { padding: 30px; }
            :root { --sidebar-width: 240px; }
        }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { 
                width: 100%; height: auto; position: relative; 
                flex-direction: row; align-items: center; padding: 10px;
            }
            .sidebar-brand { padding: 10px; }
            .sidebar-brand h3 { font-size: 14px; }
            .sidebar-brand img { width: 30px; height: 30px; }
            .sidebar-menu { 
                display: flex; padding: 0; overflow-x: auto; 
                white-space: nowrap; gap: 5px; scrollbar-width: none;
            }
            .sidebar-menu::-webkit-scrollbar { display: none; }
            .sidebar-menu li { margin-bottom: 0; }
            .sidebar-menu li a { padding: 10px 15px; font-size: 12px; }
            .sidebar-footer { display: none; }
            
            .main-content { margin-left: 0; width: 100%; padding: 20px; }
            .welcome-box { padding: 25px; border-radius: 20px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 15px; }
            .content-card { padding: 20px; }
        }

        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
            .sidebar-brand h3 span { display: none; }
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
            <li class="active"><a href="dashboard.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
            <li><a href="pengaduan.php"><i class="fa-solid fa-clipboard-list"></i> Verifikasi Laporan</a></li>
            <li><a href="riwayat_tanggapan.php"><i class="fa-solid fa-history"></i> Riwayat Tanggapan</a></li>
            <li><a href="user.php"><i class="fa-solid fa-user-gear"></i> Manajemen User</a></li>
            <li><a href="manajemen_sarana.php"><i class="fa-solid fa-cubes"></i> Manajemen Sarana</a></li>
            <li><a href="laporan_export.php"><i class="fa-solid fa-file-export"></i> Cetak Laporan</a></li>
            <li><a href="log_aktivitas.php"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Aktivitas</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="login.php" class="logout-card"><i class="fa-solid fa-sign-out-alt"></i> Keluar Sistem</a>
        </div>
    </aside>

    <div class="main-content">
        <div class="welcome-box">
            <h2>Selamat Datang </h2>
            <p>Kelola dan pantau fasilitas sekolah dalam satu dashboard terintegrasi.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fa-solid fa-file-invoice"></i></div>
                <div class="stat-info">
                    <p>Total Laporan</p>
                    <h4><?= $total_pengaduan; ?></h4>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-yellow"><i class="fa-solid fa-spinner"></i></div>
                <div class="stat-info">
                    <p>menunggu / Proses</p>
                    <h4><?= $pending_laporan; ?></h4>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-purple"><i class="fa-solid fa-users"></i></div>
                <div class="stat-info">
                    <p>Total User</p>
                    <h4><?= $total_user; ?></h4>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div class="stat-info">
                    <p>Data Sarana</p>
                    <h4><?= $total_sarana; ?></h4>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="card-header">
                <h3><i class="fa-solid fa-bolt"></i> Laporan Terbaru Masuk</h3>
                <a href="pengaduan.php" style="font-size: 13px; font-weight: 700; color: var(--primary); text-decoration: none;">Lihat Semua <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <table class="simple-table">
                <thead>
                    <tr>
                        <th>Tgl Masuk</th>
                        <th>Pelapor</th>
                        <th>Isi Laporan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($recent_reports) > 0) : ?>
                        <?php while($report = mysqli_fetch_assoc($recent_reports)) : ?>
                        <tr>
                            <td style="font-weight: 700; color: var(--primary);"><?= date('d M Y', strtotime($report['tgl_pengaduan'])); ?></td>
                            <td>
                                <span class="pelapor-info">User (<?= $report['nik']; ?>)</span>
                                <span class="pelapor-nik">NIK: <?= $report['nik']; ?></span>
                            </td>
                            <td style="color: #475569; max-width: 300px;">
                                <?= (strlen($report['isi_laporan']) > 60) ? substr($report['isi_laporan'], 0, 60).'...' : $report['isi_laporan']; ?>
                            </td>
                            <td>
                                <span class="badge-status status-<?= $report['status']; ?>">
                                    <?= ($report['status'] == '0') ? 'Menunggu' : ucfirst($report['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 40px;">
                                <i class="fa-solid fa-folder-open" style="font-size: 30px; display: block; margin-bottom: 10px;"></i>
                                Belum ada laporan masuk.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>