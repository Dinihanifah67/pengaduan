<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nik'])) {
    header("Location: login.php?pesan=belum_login");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$nik_login = $_SESSION['nik'];

// Ambil data user untuk Navbar (menggunakan NIK dari session)
$query_user = mysqli_query($koneksi, "SELECT * FROM users WHERE nisn = '$nik_login' OR nip = '$nik_login'");
$user_data  = mysqli_fetch_assoc($query_user);

$nama     = $user_data['nama_lengkap'];
$username = $user_data['username'];
$role     = $user_data['role'];
$telp     = $user_data['telp'];
$id_user  = $user_data['id_user'];

$sql = "SELECT * FROM data_pengaduan WHERE id_pengaduan = $id AND nik = '$nik_login'";
$result = mysqli_query($koneksi, $sql);

if(mysqli_num_rows($result) == 0){
    echo "<p style='text-align:center; margin-top:50px;'>Data tidak ditemukan.</p>";
    exit();
}

$d = mysqli_fetch_assoc($result);
$query_tanggapan = mysqli_query($koneksi, "SELECT * FROM tanggapanya WHERE id_pengaduan = $id ORDER BY tgl_tanggapan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan | SMKN 1 Cisarua</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary: #4a7c76; 
            --accent: #fbc02d;  
            --bg-dark: #588d87; 
            --white: #ffffff; 
            --secondary: #64748b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f1f5f9; 
            color: #1e293b;
        }

        /* --- NAVBAR STYLE --- */
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 8%; background: var(--white); position: sticky; top: 0; z-index: 1000; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.1); border-bottom: 4px solid var(--accent); height: 80px;
        }
        .logo-wrapper { display: flex; align-items: center; text-decoration: none; position: relative; height: 100%; }
        .logo-circle-nav { 
            width: 80px; height: 80px; background: #fff; border-radius: 50%; 
            display: flex; justify-content: center; align-items: center; border: 3px solid var(--accent); 
            position: absolute; top: 5px; left: 0; box-shadow: 0 10px 25px rgba(0,0,0,0.15); z-index: 1001;
        }
        .logo-circle-nav img { width: 65px; height: 65px; object-fit: contain; }
        .logo-text { font-size: 22px; font-weight: 800; color: var(--primary); margin-left: 85px; }
        .logo-text span { color: var(--accent); }

        .nav-links { display: flex; gap: 25px; align-items: center; }
        .nav-links a { text-decoration: none; color: #444; font-weight: 700; font-size: 13px; text-transform: uppercase; transition: 0.3s; }
        .nav-links a:hover { color: var(--primary); }

        .profile-trigger {
            display: flex; align-items: center; gap: 10px; padding: 5px 15px;
            background: #f8fafc; border-radius: 50px; border: 1px solid #e2e8f0; cursor: pointer;
        }
        .avatar-small { width: 32px; height: 32px; background: var(--primary); color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-weight: 800; font-size: 14px; }

        .dropdown-content {
            display: none; position: absolute; right: 0; top: calc(100% + 10px);
            background: var(--white); min-width: 240px; border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); padding: 10px; z-index: 100;
        }
        .profile-dropdown:hover .dropdown-content { display: block; }
        .dropdown-content a { color: var(--primary) !important; padding: 12px; display: block; text-decoration: none; border-radius: 8px; font-size: 14px; }


        /* --- REVISI DROPDOWN PROFILE --- */
    .profile-dropdown { position: relative; }
    
    .dropdown-content {
        display: none; 
        position: absolute; 
        right: 0; 
        top: calc(100% + 15px);
        background: var(--white); 
        min-width: 280px; 
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.15); 
        padding: 15px; 
        z-index: 1000;
        border: 1px solid #f1f5f9;
        transform-origin: top right;
        animation: dropFade 0.3s ease-out;
    }

    @keyframes dropFade {
        from { opacity: 0; transform: translateY(10px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .profile-dropdown:hover .dropdown-content { display: block; }

    .user-info-card {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        padding: 15px;
        border-radius: 15px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 8px;
        color: #475569;
        font-size: 13px;
    }

    .info-item i {
        width: 20px;
        color: var(--primary);
        font-size: 14px;
    }

    .info-item strong { color: var(--text-main); }

    .dropdown-content a {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #64748b !important;
        padding: 12px 15px;
        text-decoration: none;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        transition: 0.2s;
    }

    .dropdown-content a:hover {
        background: #f1f5f9;
        color: var(--primary) !important;
        transform: translateX(5px);
    }

    .btn-logout {
        color: #ef4444 !important;
        margin-top: 5px;
        border-top: 1px solid #f1f5f9;
        padding-top: 15px !important;
    }
        /* --- DETAIL PAGE CONTENT --- */
        .page-content { padding: 40px 20px; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        
        .header-detail { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 30px; }
        .header-detail h1 { font-size: 22px; color: var(--primary); margin: 0; }

        .detail-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px; }
        .info-card { background: #f8fafc; padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0; }
        .info-card label { display: block; font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; margin-bottom: 5px; }
        .info-card span { font-size: 14px; font-weight: 600; color: #1e293b; }
        .full-width { grid-column: span 2; }

        .photo-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px; }
        .photo-box { text-align: center; }
        .photo-box label { display: block; font-weight: 700; margin-bottom: 10px; color: var(--primary); font-size: 13px; }
        .img-fluid { width: 100%; height: 200px; object-fit: cover; border-radius: 12px; border: 3px solid #f1f5f9; }

        .tanggapan-section { margin-top: 40px; border-top: 2px dashed #e2e8f0; padding-top: 30px; }
        .tanggapan-card { background: #fff; border-left: 5px solid var(--primary); padding: 20px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 15px; position: relative; }

        /* Style khusus Estimasi */
        .estimasi-badge {
            background: #fff9db; color: #f08c00; padding: 5px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #ffe066; margin-top: 10px;
        }

        .badge { padding: 6px 15px; border-radius: 50px; font-size: 12px; font-weight: 800; }
        .status-0 { background: #fee2e2; color: #ef4444; }
        .status-proses { background: #fef9c3; color: #a16207; }
        .status-selesai { background: #dcfce7; color: #15803d; }

        .btn-back { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; background: var(--primary); color: #fff; padding: 12px 25px; border-radius: 12px; font-weight: 700; transition: 0.3s; margin-top: 20px; }
        
        @media (max-width: 650px) {
            .detail-grid, .photo-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="home.php" class="logo-wrapper">
            <div class="logo-circle-nav"><img src="smk.png" alt="Logo"></div>
            <div class="logo-text">SMART-<span>CIS</span></div>
        </a>
        <div class="nav-links">
            <a href="home.php">Beranda</a>
            <a href="pengaduan.php">Buat Pengaduan</a>
            <a href="riwayat.php">Riwayat Saya</a>
           <div class="profile-dropdown">
    <div class="profile-trigger">
        <div class="avatar-small"><?= strtoupper(substr($nama, 0, 1)); ?></div>
        <div style="display: flex; flex-direction: column; text-align: left;">
            <span style="font-weight: 800; font-size: 12px; color: #1e293b;"><?= $nama; ?></span>
            <span style="font-size: 9px; color: #64748b; font-weight: 700; text-transform: uppercase;">
                <?= $role; ?> 
            </span>
        </div>
        <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #94a3b8;"></i>
    </div>

    <div class="dropdown-content">
        <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; font-weight: 800; margin-bottom: 10px; padding-left: 5px;">
            Detail Akun
        </div>
        
        <div class="user-info-card">
            <div class="info-item">
                <i class="fa-solid fa-circle-user"></i>
                <span>Username: <strong><?= $username; ?></strong></span>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-id-card"></i>
                <span><?= ($role == 'siswa') ? 'NISN' : 'NIP'; ?>: <strong><?= $nik_login; ?></strong></span>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-graduation-cap"></i>
               <span><?= ($role == 'siswa') ? 'Kelas' : 'Mapel'; ?>: <strong><?= ($role == 'siswa') ? ($user_data['kelas'] ?? '-') : ($user_data['mapel'] ?? '-'); ?></strong></span>
        </div>
            <div class="info-item">
                <i class="fa-solid fa-phone"></i>
                <span><?= $telp; ?></span>
            </div>
        </div>

        <a href="update.php?edit_pw=<?= $id_user; ?>">
            <i class="fa-solid fa-key"></i> Ganti Password
        </a>
        <a href="login.php" class="btn-logout">
            <i class="fa-solid fa-right-from-bracket"></i> Keluar Aplikasi
        </a>
    </div>
</div>
    </nav>

    <div class="page-content">
        <div class="container">
            <div class="header-detail">
                <h1><i class="fa-solid fa-circle-info"></i> Detail Laporan Anda</h1>
                <div>
                    <?php 
                    if($d['status'] == '0') echo "<span class='badge status-0'>MENUNGGU</span>";
                    elseif($d['status'] == 'proses') echo "<span class='badge status-proses'>PROSES</span>";
                    else echo "<span class='badge status-selesai'>SELESAI</span>";
                    ?>
                </div>
            </div>

            <div class="detail-grid">
                <div class="info-card">
                    <label>Tanggal Pengaduan</label>
                    <span><?= date('d M Y', strtotime($d['tgl_pengaduan'])) ?></span>
                </div>
                <div class="info-card">
                    <label>Kategori & Prioritas</label>
                    <span><?= $d['kategori'] ?> (<?= $d['prioritas'] ?>)</span>
                </div>
                <div class="info-card full-width">
                    <label>Lokasi Kejadian</label>
                    <span><i class="fa-solid fa-map-location-dot"></i> <?= $d['lokasi'] ?></span>
                </div>
                <div class="info-card full-width">
                    <label>Isi Laporan</label>
                    <span><?= nl2br($d['isi_laporan']) ?></span>
                </div>
            </div>

            <div class="photo-grid">
                <div class="photo-box">
                    <label>Foto Kejadian (Before)</label>
                    <?php if(!empty($d['foto'])): ?>
                        <img src="uploads/<?= $d['foto'] ?>" class="img-fluid">
                    <?php else: ?>
                        <div class="img-fluid" style="background:#eee; display:flex; align-items:center; justify-content:center; color:#999;">No Image</div>
                    <?php endif; ?>
                </div>
                <div class="photo-box">
                    <label>Bukti Perbaikan (After)</label>
                    <?php if(!empty($d['foto_after'])): ?>
                        <img src="../uploads/<?= $d['foto_after'] ?>" class="img-fluid" style="border-color: #dcfce7;">
                    <?php else: ?>
                        <div class="img-fluid" style="background:#eee; display:flex; align-items:center; justify-content:center; color:#999;">Belum Diperbaiki</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="tanggapan-section">
                <h2 style="font-size: 18px; color: var(--primary); margin-bottom: 20px;"><i class="fa-solid fa-comments"></i> Tanggapan Petugas</h2>
                
                <?php if(mysqli_num_rows($query_tanggapan) > 0): ?>
                    <?php while($t = mysqli_fetch_assoc($query_tanggapan)): ?>
                        <div class="tanggapan-card">
                            <small style="color: var(--secondary); display: block; margin-bottom: 10px;">
                                <i class="fa-regular fa-clock"></i> <?= date('d M Y, H:i', strtotime($t['tgl_tanggapan'])) ?> WIB
                            </small>
                            
                            <p style="margin: 0; font-size: 14px; line-height: 1.5; color: #334155;">
                                <strong>Pesan:</strong> <?= $t['tanggapan'] ?>
                            </p>

                            <?php if($t['estimasi_hari'] > 0): ?>
                                <div class="estimasi-badge">
                                    <i class="fa-solid fa-hourglass-half"></i> 
                                    Estimasi Selesai: <strong><?= $t['estimasi_hari'] ?> Hari</strong>
                                </div>
                            <?php elseif($t['status'] == 'selesai'): ?>
                                <div class="estimasi-badge" style="background: #e6fffa; color: #088f8f; border-color: #b2f5ea;">
                                    <i class="fa-solid fa-check-double"></i> Perbaikan Selesai
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="text-align: center; color: #94a3b8; font-style: italic; font-size: 14px; padding: 20px; background: #f8fafc; border-radius: 10px;">
                        Belum ada tanggapan dari petugas.
                    </p>
                <?php endif; ?>
            </div>

            <a href="riwayat.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Kembali ke Riwayat</a>
        </div>
    </div>
</body>
</html>