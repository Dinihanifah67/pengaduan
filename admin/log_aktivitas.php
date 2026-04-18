<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../index.php?pesan=belum_login");
    exit();
}

// Ambil data log
$query_log = mysqli_query($koneksi, "SELECT waktu, aksi, 'ADMIN' as nama_user FROM log_aktivitass ORDER BY waktu DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas | Sarpras</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary: #4a7c76; 
            --accent: #fbc02d;  
            --bg-body: #f4f7f6; /* Warna disamakan dengan dashboard */
            --white: #ffffff;
            --sidebar-color: #3d6661;
            --text-muted: #64748b; /* Warna disamakan dengan dashboard */
            --danger: #ef4444;
            --sidebar-width: 280px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); display: flex; color: #1e293b; min-height: 100vh; }

        /* --- SIDEBAR --- */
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

     /* --- MAIN CONTENT (DENGAN STIKER GRADASI) --- */
        .main-content { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 40px 50px; }
        
        .welcome-box { 
            background: linear-gradient(135deg, var(--primary), #63a39b);
            padding: 35px;
            border-radius: 30px;
            color: white;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden; /* Supaya stiker gak keluar batas */
            box-shadow: 0 15px 30px rgba(74, 124, 118, 0.2);
        }

        /* INI STIKER NYA */
        .welcome-box::after {
            content: '🕒';
            position: absolute;
            right: -20px;
            bottom: -20px;
            font-size: 150px;
            opacity: 0.1;
            transform: rotate(-15deg);
        }

        .welcome-box h2 { font-size: 32px; font-weight: 800; margin-bottom: 8px; position: relative; z-index: 1; }
        .welcome-box p { opacity: 0.9; font-weight: 500; font-size: 16px; position: relative; z-index: 1; }
        /* --- TABLE AREA (Disamakan dengan Dashboard) --- */
        .content-card { 
            background: var(--white); 
            border-radius: 30px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.03); 
            padding: 35px; 
            border: 1px solid #f1f5f9; 
        }
        .card-header { display: flex; align-items: center; gap: 12px; margin-bottom: 30px; }
        .card-header h3 { font-size: 20px; font-weight: 800; color: #1e293b; }
        .card-header i { color: var(--accent); font-size: 20px; }
        
        .simple-table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
        .simple-table th { text-align: left; padding: 10px 20px; font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; font-weight: 800; }
        .simple-table td { padding: 20px; font-size: 14px; background: #fff; transition: 0.3s; }
        
        .simple-table tr td:first-child { border-radius: 16px 0 0 16px; border-left: 1px solid #f1f5f9; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; }
        .simple-table tr td:last-child { border-radius: 0 16px 16px 0; border-right: 1px solid #f1f5f9; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; }
        .simple-table tr:hover td { background: #f8fafc; border-color: var(--primary); }
        
        .log-time { font-weight: 700; color: var(--primary); }
        .user-badge { background: #f1f5f9; padding: 6px 12px; border-radius: 10px; font-weight: 800; font-size: 11px; color: #475569; text-transform: uppercase; }
        .action-text { color: #334155; line-height: 1.5; font-weight: 500; }

        /* Media Query Mobile */
        @media (max-width: 768px) {
            .main-content { margin-left: 0; width: 100%; padding: 20px; }
            .sidebar { display: none; } /* Sidebar disembunyikan untuk fokus ke konten di mobile */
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
            <li><a href="user.php"><i class="fa-solid fa-user-gear"></i> Manajemen User</a></li>
            <li><a href="manajemen_sarana.php"><i class="fa-solid fa-cubes"></i> Manajemen Sarana</a></li>
            <li><a href="laporan_export.php"><i class="fa-solid fa-file-export"></i> Cetak Laporan</a></li>
            <li class="active"><a href="log_aktivitas.php"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Aktivitas</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="login.php" class="logout-card"><i class="fa-solid fa-sign-out-alt"></i> Keluar Sistem</a>
        </div>
    </aside>

    <div class="main-content">
        <div class="welcome-box">
            <h2>Riwayat Aktivitas </h2>
            <p>Memantau seluruh jejak aksi yang dilakukan oleh pengguna di sistem secara real-time.</p>
        </div>

        <div class="content-card">
            <div class="card-header">
                <i class="fa-solid fa-list-check"></i>
                <h3>Log Sistem Terbaru</h3>
            </div>
            <table class="simple-table">
                <thead>
                    <tr>
                        <th width="20%">Waktu</th>
                        <th width="20%">Nama Pengguna</th>
                        <th width="60%">Aksi / Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($query_log) > 0) : ?>
                        <?php while($log = mysqli_fetch_assoc($query_log)) : ?>
                        <tr>
                            <td class="log-time"><?= date('d M Y | H:i', strtotime($log['waktu'])); ?></td>
                            <td><span class="user-badge"><?= $log['nama_user']; ?></span></td>
                            <td class="action-text"><?= $log['aksi']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 30px;">Belum ada riwayat aktivitas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>