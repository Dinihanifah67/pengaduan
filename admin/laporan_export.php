<?php
session_start();
include 'koneksi.php';

// 1. Proteksi Admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../login.php?pesan=belum_login");
    exit();
}

// Ambil nama admin dari session untuk log
$nama_admin = $_SESSION['nama_lengkap'] ?? 'Admin';

// 2. Filter Tanggal
$tgl_mulai = isset($_GET['mulai']) ? $_GET['mulai'] : '';
$tgl_selesai = isset($_GET['selesai']) ? $_GET['selesai'] : '';

// 3. Query Utama
if (!empty($tgl_mulai) && !empty($tgl_selesai)) {
    $query_str = "SELECT * FROM data_pengaduan WHERE tgl_pengaduan BETWEEN '$tgl_mulai' AND '$tgl_selesai' ORDER BY id_pengaduan DESC";
    mysqli_query($koneksi, "INSERT INTO log_aktivitass (nama_user, aksi) VALUES ('$nama_admin', 'Memfilter data laporan dari $tgl_mulai sampai $tgl_selesai')");
} else {
    $query_str = "SELECT * FROM data_pengaduan ORDER BY id_pengaduan DESC";
    mysqli_query($koneksi, "INSERT INTO log_aktivitass (nama_user, aksi) VALUES ('$nama_admin', 'Membuka halaman Cetak Laporan (Seluruh Data)')");
}

$cetak = mysqli_query($koneksi, $query_str);

if (!$cetak) {
    die("Gagal tarik data: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan | Admin Sarpras</title>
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
            --sidebar-width: 280px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); display: flex; color: #1e293b; min-height: 100vh; }

        /* --- SIDEBAR --- */
        .sidebar { width: var(--sidebar-width); height: 100vh; background-color: var(--sidebar-color); color: white; position: fixed; display: flex; flex-direction: column; z-index: 1000; box-shadow: 10px 0 30px rgba(0,0,0,0.05); }
        .sidebar-brand { padding: 40px 30px; display: flex; align-items: center; gap: 12px; }
        .sidebar-brand img { width: 40px; height: 40px; border-radius: 50%; border: 2px solid var(--accent); background: white; padding: 2px; }
        .sidebar-brand h3 { font-size: 18px; font-weight: 800; }
        .sidebar-brand span { color: var(--accent); }
        .sidebar-menu { list-style: none; padding: 10px 20px; flex-grow: 1; }
        .sidebar-menu li { margin-bottom: 8px; }
        .sidebar-menu li a { display: flex; align-items: center; padding: 14px 18px; color: rgba(255,255,255,0.7); text-decoration: none; transition: all 0.3s ease; font-size: 14px; font-weight: 600; border-radius: 14px; }
        .sidebar-menu li a i { width: 25px; font-size: 16px; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background: var(--accent); color: #4d431d; }
        .sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .logout-card { background: rgba(239, 68, 68, 0.2); padding: 12px; border-radius: 16px; display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; color: #ffb3b3; font-weight: 700; font-size: 13px; transition: 0.3s; }
        .logout-card:hover { background: var(--danger); color: white; }

        /* --- MAIN CONTENT (SESUAI DASHBOARD) --- */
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
            content: '📊';
            position: absolute;
            right: -20px;
            bottom: -20px;
            font-size: 150px;
            opacity: 0.1;
            transform: rotate(-15deg);
        }
        .welcome-box h2 { font-size: 32px; font-weight: 800; margin-bottom: 8px; }
        .welcome-box p { opacity: 0.9; font-weight: 500; font-size: 16px; }

        .content-card { 
            background: var(--white); 
            border-radius: 30px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.03); 
            padding: 35px; 
            border: 1px solid #f1f5f9; 
        }

        /* --- FILTER SECTION --- */
        .filter-section {
            background: #f8fafc;
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }

        .form-row { display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; }
        .form-group { display: flex; flex-direction: column; gap: 8px; flex: 1; min-width: 200px; }
        .form-group label { font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; }
        .form-control { 
            padding: 12px 15px; 
            border-radius: 12px; 
            border: 1px solid #cbd5e1; 
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(74, 124, 118, 0.1); }
        
        .btn-group { display: flex; gap: 10px; }
        .btn-action { 
            padding: 12px 25px; 
            border-radius: 12px; 
            font-weight: 700; 
            cursor: pointer; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            border: none;
            transition: 0.3s;
            font-size: 14px;
        }
        .btn-preview { background: #64748b; color: white; }
        .btn-print { background: var(--primary); color: white; }
        .btn-action:hover { opacity: 0.9; transform: translateY(-2px); }

        /* --- TABLE AREA --- */
        .preview-area { margin-top: 30px; padding: 20px; border: 1px dashed #cbd5e1; border-radius: 20px; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 20px; margin-bottom: 25px; }
        .kop-surat h2 { font-size: 22px; font-weight: 800; color: #000; }
        .kop-surat p { font-size: 13px; color: #333; }

        .table-print { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table-print th, .table-print td { border: 1px solid #333; padding: 12px; font-size: 12px; text-align: left; }
        .table-print th { background: #f1f5f9; font-weight: 800; text-transform: uppercase; }

        /* --- PRINT LOGIC --- */
        @media print {
            @page { size: landscape; margin: 1cm; }
            .sidebar, .filter-section, .sidebar-footer, .welcome-box, h2 { display: none !important; }
            .main-content { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
            .content-card { border: none !important; box-shadow: none !important; padding: 0 !important; }
            .preview-area { border: none !important; padding: 0 !important; }
            body { background: white !important; }
        }

        /* Responsive Sidebar Mobile */
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: relative; flex-direction: row; padding: 10px; }
            .sidebar-brand { padding: 10px; }
            .sidebar-menu { display: flex; padding: 0; overflow-x: auto; gap: 5px; }
            .main-content { margin-left: 0; width: 100%; padding: 20px; }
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
            <li class="active"><a href="laporan_export.php"><i class="fa-solid fa-file-export"></i> Cetak Laporan</a></li>
            <li><a href="log_aktivitas.php"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Aktivitas</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="login.php" class="logout-card"><i class="fa-solid fa-sign-out-alt"></i> Keluar Sistem</a>
        </div>
    </aside>

    <div class="main-content">
        <div class="welcome-box">
            <h2>Cetak Laporan </h2>
            <p>Generate data laporan pengaduan sarana dan prasarana dalam format cetak atau PDF.</p>
        </div>

        <div class="content-card">
            <div class="filter-section">
                <form action="" method="GET" class="form-row">
                    <div class="form-group">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="mulai" class="form-control" value="<?= htmlspecialchars($tgl_mulai) ?>">
                    </div>
                    <div class="form-group">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="selesai" class="form-control" value="<?= htmlspecialchars($tgl_selesai) ?>">
                    </div>
                    <div class="btn-group">
                        <button type="submit" class="btn-action btn-preview">
                            <i class="fa-solid fa-magnifying-glass"></i> Filter
                        </button>
                        <button type="button" onclick="window.print()" class="btn-action btn-print">
                            <i class="fa-solid fa-print"></i> Cetak / PDF
                        </button>
                    </div>
                </form>
            </div>

            <div class="preview-area">
                <div class="kop-surat">
                    <h2>LAPORAN PENGADUAN SARANA & PRASARANA</h2>
                    <h2>SMKN 1 CISARUA</h2>
                    <p>Jl. Kolonel Masturi No.10, Kec. Cisarua, Kabupaten Bandung Barat, Jawa Barat 40551</p>
                </div>

                <div style="font-size: 13px; margin-bottom: 15px; display: flex; justify-content: space-between; font-weight: 600;">
                    <span>Periode: <?= $tgl_mulai ? date('d M Y', strtotime($tgl_mulai))." s/d ".date('d M Y', strtotime($tgl_selesai)) : "Semua Data" ?></span>
                    <span>Dicetak Oleh: <?= htmlspecialchars($nama_admin) ?></span>
                </div>

                <table class="table-print">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Tanggal</th>
                            <th width="15%">NIK Pelapor</th>
                            <th width="15%">Lokasi</th>
                            <th width="30%">Isi Laporan</th>
                            <th width="10%">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if(mysqli_num_rows($cetak) > 0):
                            while($row = mysqli_fetch_assoc($cetak)) : 
                        ?>
                        <tr>
                            <td style="text-align: center;"><?= $no++ ?></td>
                            <td><?= date('d/m/Y', strtotime($row['tgl_pengaduan'])) ?></td>
                            <td><?= htmlspecialchars($row['nik']) ?></td>
                            <td><?= htmlspecialchars($row['lokasi']) ?></td>
                            <td><?= htmlspecialchars($row['isi_laporan']) ?></td>
                            <td>
                                <?php 
                                    if($row['status'] == '0') echo 'Menunggu';
                                    elseif($row['status'] == 'proses') echo 'Proses';
                                    else echo 'Selesai';
                                ?>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: #94a3b8;">Tidak ada data laporan ditemukan.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

              <div style="margin-top: 50px; text-align: right; padding-right: 50px; font-size: 14px;">
    <p>Cisarua, <?= date('d F Y') ?></p>
    <p style="margin-bottom: 80px;">Petugas Administrator,</p>
    <p><strong>( Admin )</strong></p>
</div>
            </div>
        </div>
    </div>
</body>
</html>