<?php
session_start();
include 'koneksi.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php?pesan=belum_login");
    exit();
}

// Ambil ID dari session untuk data profil detail
$id_user = $_SESSION['id_user'];
$query_user = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id_user'");
$user_data  = mysqli_fetch_assoc($query_user);

// Variabel profil
$nik = ($user_data['role'] == 'siswa') ? $user_data['nisn'] : $user_data['nip'];
$nama     = $user_data['nama_lengkap'];
$username = $user_data['username'];
$telp     = $user_data['telp'];
$role     = $user_data['role'];

// 2. Ambil Parameter Filter & Search
$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';
$keyword   = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, $_GET['keyword']) : '';

// 3. Query Dasar
$sql_query = "SELECT * FROM data_pengaduan WHERE nik = '$nik'";

if (!empty($tgl_awal) && !empty($tgl_akhir)) {
    $sql_query .= " AND tgl_pengaduan BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

if (!empty($keyword)) {
    $sql_query .= " AND (lokasi LIKE '%$keyword%' OR kategori LIKE '%$keyword%' OR isi_laporan LIKE '%$keyword%')";
}

$sql_query .= " ORDER BY tgl_pengaduan DESC";
$result = mysqli_query($koneksi, $sql_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengaduan | SMKN 1 Cisarua</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary: #4a7c76; 
            --accent: #fbc02d;  
            --bg-dark: #588d87; 
            --white: #ffffff; 
            --text-muted: #f1f5f9;
            --text-main: #1e293b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc; 
            color: var(--text-main); 
            line-height: 1.6; 
        }

        /* --- NAVBAR STYLE (IDENTIK DENGAN HOME) --- */
        .navbar {
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            padding: 0 8%; 
            background: var(--white); 
            position: sticky; 
            top: 0; 
            z-index: 1000; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-bottom: 4px solid var(--accent);
            height: 80px;
        }

        .logo-wrapper { 
            display: flex; 
            align-items: center; 
            text-decoration: none; 
            position: relative; 
            height: 100%;
        }

        .logo-circle-nav { 
            width: 80px; height: 80px; 
            background: #fff; 
            border-radius: 50%; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            border: 3px solid var(--accent); 
            position: absolute; 
            top: 5px; left: 0;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15); 
            z-index: 1001;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .logo-circle-nav img { width: 65px; height: 65px; object-fit: contain; }
        .logo-text { font-size: 22px; font-weight: 800; color: var(--primary); margin-left: 85px; }
        .logo-text span { color: var(--accent); }

        .nav-links { display: flex; gap: 25px; align-items: center; }
        .nav-links a { text-decoration: none; color: #444; font-weight: 700; font-size: 13px; text-transform: uppercase; transition: 0.3s; }
        .nav-links a:hover { color: var(--primary); }

        /* --- DROPDOWN PROFILE (IDENTIK DENGAN HOME) --- */
        .profile-dropdown { position: relative; }
        .profile-trigger {
            display: flex; align-items: center; gap: 10px; padding: 5px 15px;
            background: #f8fafc; border-radius: 50px; border: 1px solid #e2e8f0; cursor: pointer;
        }
        .avatar-small { width: 32px; height: 32px; background: var(--primary); color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-weight: 800; font-size: 14px; }

        .dropdown-content {
            display: none; position: absolute; right: 0; top: calc(100% + 15px);
            background: var(--white); min-width: 280px; border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.15); padding: 15px; z-index: 1000;
            border: 1px solid #f1f5f9; animation: dropFade 0.3s ease-out;
        }
        @keyframes dropFade { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .profile-dropdown:hover .dropdown-content { display: block; }

        .user-info-card { background: linear-gradient(135deg, #f8fafc, #f1f5f9); padding: 15px; border-radius: 15px; margin-bottom: 12px; border: 1px solid #e2e8f0; }
        .info-item { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; color: #475569; font-size: 13px; }
        .info-item i { width: 20px; color: var(--primary); }
        .dropdown-content a { display: flex; align-items: center; gap: 10px; color: #64748b !important; padding: 12px; text-decoration: none; border-radius: 12px; font-size: 14px; font-weight: 700; transition: 0.2s; }
        .dropdown-content a:hover { background: #f1f5f9; color: var(--primary) !important; transform: translateX(5px); }
        .btn-logout { color: #ef4444 !important; border-top: 1px solid #f1f5f9; margin-top: 5px; padding-top: 15px !important; }

        /* --- HERO SECTION (STYLE HOME) --- */
        .hero { 
            min-height: 350px;
            padding: 80px 8% 120px; 
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-align: center; position: relative;
            background: linear-gradient(rgba(74, 124, 118, 0.85), rgba(88, 141, 135, 0.8)), url('uploads/1.jpeg');
            background-size: cover; background-position: center;
        }
        .hero::after {
            content: ''; position: absolute; bottom: -2px; left: 0; width: 100%; height: 80px;
            background: #f8fafc; clip-path: ellipse(80% 100% at 50% 100%);
        }
        .hero h1 { font-size: 42px; font-weight: 800; color: var(--white); }
        .hero h1 span { color: var(--accent); }
        .hero p { color: var(--text-muted); font-size: 18px; margin-top: 10px; }

        /* --- CONTENT AREA --- */
        .container { max-width: 1200px; margin: -50px auto 80px; padding: 0 20px; position: relative; z-index: 10; }

        .filter-card { background: var(--white); padding: 30px; border-radius: 25px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); margin-bottom: 30px; border: 1px solid #f1f5f9; }
        .filter-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; align-items: flex-end; }
        
        label { font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; margin-bottom: 8px; display: block; letter-spacing: 0.5px; }
        input { width: 100%; padding: 14px; border: 1.5px solid #e2e8f0; border-radius: 12px; outline: none; font-family: inherit; transition: 0.3s; }
        input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(74, 124, 118, 0.1); }
        
        .btn-filter { background: var(--primary); color: white; border: none; padding: 14px; border-radius: 12px; font-weight: 800; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 12px rgba(74, 124, 118, 0.2); }
        .btn-filter:hover { background: #3a635f; transform: translateY(-2px); }
        .btn-reset { background: #f1f5f9; color: #64748b; text-decoration: none; text-align: center; padding: 14px; border-radius: 12px; font-weight: 800; font-size: 13px; transition: 0.3s; }
        .btn-reset:hover { background: #e2e8f0; }

        /* --- TABLE STYLE --- */
        .table-container { background: white; border-radius: 25px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; }
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th { background: #f8fafc; padding: 20px; text-align: left; color: var(--primary); font-size: 12px; font-weight: 800; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; }
        td { padding: 20px; border-bottom: 1px solid #f8fafc; font-size: 14px; vertical-align: middle; color: #475569; }
        
        .img-preview { width: 65px; height: 65px; object-fit: cover; border-radius: 15px; border: 3px solid #f1f5f9; }
        .badge { padding: 8px 16px; border-radius: 50px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
        .status-0 { background: #fff1f2; color: #e11d48; }
        .status-proses { background: #fffbeb; color: #d97706; }
        .status-selesai { background: #f0fdf4; color: #16a34a; }

        .btn-detail {
            display: inline-flex; align-items: center; gap: 8px; background: #f8fafc; color: var(--primary);
            text-decoration: none; padding: 10px 18px; border-radius: 10px; font-size: 12px; font-weight: 700;
            transition: 0.3s; border: 1px solid #e2e8f0;
        }
        .btn-detail:hover { background: var(--primary); color: white; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(74, 124, 118, 0.2); }

        @media (max-width: 992px) {
            .nav-links { display: none; }
            .hero h1 { font-size: 32px; }
            .logo-circle-nav { width: 60px; height: 60px; top: 10px; }
            .logo-circle-nav img { width: 45px; height: 45px; }
            .logo-text { margin-left: 75px; font-size: 18px; }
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
            <a href="riwayat.php" style="color: var(--primary);">Riwayat Saya</a>
            
            <div class="profile-dropdown">
                <div class="profile-trigger">
                    <div class="avatar-small"><?= strtoupper(substr($nama, 0, 1)); ?></div>
                    <div style="display: flex; flex-direction: column; text-align: left;">
                        <span style="font-weight: 800; font-size: 12px; color: #1e293b;"><?= $nama; ?></span>
                        <span style="font-size: 9px; color: #64748b; font-weight: 700; text-transform: uppercase;"><?= $role; ?></span>
                    </div>
                    <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #94a3b8;"></i>
                </div>

                <div class="dropdown-content">
                    <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; font-weight: 800; margin-bottom: 10px; padding-left: 5px;">Detail Akun</div>
                    <div class="user-info-card">
                        <div class="info-item"><i class="fa-solid fa-circle-user"></i><span>Username: <strong><?= $username; ?></strong></span></div>
                        <div class="info-item"><i class="fa-solid fa-id-card"></i><span><?= ($role == 'siswa') ? 'NISN' : 'NIP'; ?>: <strong><?= $nik; ?></strong></span></div>
  <div class="info-item">
                <i class="fa-solid fa-graduation-cap"></i>
                <span><?= ($role == 'siswa') ? 'Kelas' : 'Mapel'; ?>: <strong><?= ($role == 'siswa') ? ($user_data['kelas'] ?? '-') : ($user_data['mapel'] ?? '-'); ?></strong></span>
        </div>
                        <div class="info-item"><i class="fa-solid fa-phone"></i><span><?= $telp; ?></span></div>
                    </div>
                    <a href="update.php?edit_pw=<?= $id_user; ?>"><i class="fa-solid fa-key"></i> Ganti Password</a>
                    <a href="login.php" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Keluar Aplikasi</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="hero">
        <h1>Riwayat <span>Pengaduan</span></h1>
        <p>Pantau status dan perkembangan laporan sarana prasarana Anda.</p>
    </header>

    <div class="container">
        <div class="filter-card">
            <form action="riwayat.php" method="GET" class="filter-form">
                <div>
                    <label><i class="fa-solid fa-calendar"></i> Dari Tanggal</label>
                    <input type="date" name="tgl_awal" value="<?= $tgl_awal ?>">
                </div>
                <div>
                    <label><i class="fa-solid fa-calendar"></i> Sampai Tanggal</label>
                    <input type="date" name="tgl_akhir" value="<?= $tgl_akhir ?>">
                </div>
                <div>
                    <label><i class="fa-solid fa-search"></i> Kata Kunci</label>
                    <input type="text" name="keyword" placeholder="Cari lokasi atau masalah..." value="<?= htmlspecialchars($keyword) ?>">
                </div>
                <button type="submit" class="btn-filter">FILTER DATA</button>
                <a href="riwayat.php" class="btn-reset">RESET</a>
            </form>
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Info Laporan</th>
                            <th>Kategori & Lokasi</th>
                            <th>Isi Laporan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(mysqli_num_rows($result) > 0) {
                            while($d = mysqli_fetch_array($result)) {
                        ?>
                        <tr>
                            <td>
                                <?php if(!empty($d['foto'])): ?>
                                    <img src="uploads/<?= $d['foto'] ?>" class="img-preview">
                                <?php else: ?>
                                    <div style="width:65px; height:65px; background:#f1f5f9; border-radius:15px; display:flex; align-items:center; justify-content:center;">
                                        <i class="fa-solid fa-image-slash" style="color:#cbd5e1; font-size: 20px;"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--text-main);"><?= date('d M Y', strtotime($d['tgl_pengaduan'])) ?></div>
                                <small style="color: var(--primary); font-weight: 800; text-transform: uppercase; font-size: 10px;"><?= $d['prioritas'] ?></small>
                            </td>
                            <td>
                                <div style="color: var(--primary); font-weight: 700;"><?= $d['kategori'] ?></div>
                                <div style="font-size: 12px; color: #64748b;"><i class="fa-solid fa-location-dot"></i> <?= $d['lokasi'] ?></div>
                            </td>
                            <td style="max-width: 250px; font-size: 13px;">
                                <?= (strlen($d['isi_laporan']) > 60) ? substr($d['isi_laporan'], 0, 60).'...' : $d['isi_laporan']; ?>
                            </td>
                            <td>
                                <?php if($d['status'] == '0'): ?>
                                    <span class="badge status-0">Menunggu</span>
                                <?php elseif($d['status'] == 'proses'): ?>
                                    <span class="badge status-proses">Proses</span>
                                <?php else: ?>
                                    <span class="badge status-selesai">Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="detail_pengaduan.php?id=<?= $d['id_pengaduan'] ?>" class="btn-detail">
                                    <i class="fa-solid fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center; padding: 80px; color: #94a3b8;'><i class='fa-solid fa-folder-open' style='font-size: 48px; display:block; margin-bottom: 15px; opacity:0.5;'></i> Belum ada laporan yang sesuai.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>