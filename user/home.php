<?php
session_start();
include 'koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php?pesan=belum_login");
    exit();
}

// Ambil ID dari session
$id_user = $_SESSION['id_user'];

// AMBIL DATA TERBARU DARI DATABASE
$query_user = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id_user'");
$user_data  = mysqli_fetch_assoc($query_user);

// Definisikan variabel dari database
$nik      = ($user_data['role'] == 'siswa') ? $user_data['nisn'] : $user_data['nip']; 
$nama     = $user_data['nama_lengkap'];
$username = $user_data['username'];
$telp     = $user_data['telp'];
$role     = $user_data['role'];

// Hitung Statistik
$q_total = mysqli_query($koneksi, "SELECT * FROM data_pengaduan WHERE nik='$nik'");
$total_laporan = mysqli_num_rows($q_total);

$q_proses = mysqli_query($koneksi, "SELECT * FROM data_pengaduan WHERE nik='$nik' AND status='proses'");
$proses = mysqli_num_rows($q_proses);

$q_selesai = mysqli_query($koneksi, "SELECT * FROM data_pengaduan WHERE nik='$nik' AND status='selesai'");
$selesai = mysqli_num_rows($q_selesai);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelapor | SMKN 1 Cisarua</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary: #4a7c76; 
            --accent: #fbc02d;  
            --bg-dark: #588d87; 
            --white: #ffffff; 
            --text-muted: #f1f5f9;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg-dark); 
            background-image: url('https://www.transparenttextures.com/patterns/p6.png');
            color: var(--white); 
            line-height: 1.6; 
            overflow-x: hidden; 
        }

        /* --- NAVBAR STYLE --- */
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
            width: 80px;     /* Ukuran diperkecil */
            height: 80px;    /* Ukuran diperkecil */
            background: #fff; 
            border-radius: 50%; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            border: 3px solid var(--accent); 
            position: absolute; 
            top: 5px;        /* Posisi disesuaikan agar rapi */
            left: 0;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15); 
            z-index: 1001;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .logo-circle-nav img { 
            width: 65px;     /* Ukuran gambar disesuaikan */
            height: 65px; 
            object-fit: contain;
            transition: transform 0.4s ease;
        }

        .logo-text { 
            font-size: 22px; 
            font-weight: 800; 
            color: var(--primary); 
            letter-spacing: -0.5px; 
            margin-left: 85px; /* Jarak teks ke logo diperpendek */
        }
        .logo-text span { color: var(--accent); }

        /* Hover Effect pada Logo */
        .logo-wrapper:hover .logo-circle-nav {
            transform: scale(1.1) rotate(5deg);
            border-color: var(--primary);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        .logo-wrapper:hover .logo-circle-nav img {
            transform: scale(1.1);
        }

        /* Nav links & Profile */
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
        .dropdown-content a:hover { background: #f1f5f9; }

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
        /* HERO SECTION */
        .hero { 
            min-height: 550px;
            padding: 100px 8% 180px; 
            display: flex; 
            flex-direction: column;
            align-items: center; 
            justify-content: center;
            text-align: center;
            position: relative;
            background: linear-gradient(rgba(74, 124, 118, 0.8), rgba(88, 141, 135, 0.7)), 
                        url('uploads/1.jpeg');
            background-size: cover;
            background-position: center;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0; width: 100%; height: 120px;
            background: #ffffff;
            clip-path: ellipse(80% 100% at 50% 100%);
        }

        .hero-text { max-width: 850px; z-index: 2; }
        .typing-container { font-size: clamp(32px, 5vw, 54px); font-weight: 800; margin-bottom: 20px; line-height: 1.1; min-height: 110px; }
        .typing-text { color: var(--accent); text-shadow: 2px 2px 8px rgba(0,0,0,0.3); }
        .cursor { display: inline-block; width: 3px; background-color: var(--accent); margin-left: 5px; animation: blink 0.7s infinite; }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }

        .btn-main { 
            background: var(--accent); color: #4d431d; padding: 18px 40px; 
            border-radius: 50px; text-decoration: none; font-weight: 800; 
            display: inline-flex; align-items: center; gap: 12px; 
            transition: 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            font-size: 15px;
        }
        .btn-main:hover { transform: translateY(-5px); background: var(--white); color: var(--primary); }

        /* STATS SECTION */
        .content-body { background: #ffffff; padding-bottom: 100px; margin-top: -2px; }
        .grid-cards { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
            gap: 30px; 
            padding: 0 8%;
            position: relative;
            top: -60px; 
            z-index: 10;
        }
        
        .card { 
            background: var(--white); padding: 40px; border-radius: 25px; 
            text-align: center; transition: 0.4s;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border: 1px solid #f1f5f9;
        }
        .card:hover { transform: translateY(-10px); border-color: var(--accent); box-shadow: 0 30px 60px rgba(0,0,0,0.12); }
        .card-icon { 
            width: 70px; height: 70px; border-radius: 20px; 
            display: flex; justify-content: center; align-items: center; 
            font-size: 28px; margin: 0 auto 25px; 
        }
        .card h3 { font-size: 15px; text-transform: uppercase; color: #94a3b8; font-weight: 800; letter-spacing: 1px; }
        .card .number { font-size: 56px; font-weight: 900; color: var(--primary); line-height: 1; margin-top: 10px; }

        @media (max-width: 992px) { 
            .hero { min-height: 400px; padding-top: 80px; padding-bottom: 120px; } 
            .nav-links { display: none; }
            .logo-circle-nav { width: 60px; height: 60px; top: 10px; }
            .logo-circle-nav img { width: 35px; height: 35px; }
            .logo-text { margin-left: 75px; font-size: 18px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="home.php" class="logo-wrapper">
            <div class="logo-circle-nav">
                <img src="smk.png" alt="Logo">
            </div>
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
                <span><?= ($role == 'siswa') ? 'NISN' : 'NIP'; ?>: <strong><?= $nik; ?></strong></span>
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

    <header class="hero">
        <div class="hero-text">
            <div class="typing-container">
                Selamat Datang <br><span class="typing-text" id="typewriter"></span><span class="cursor"></span>
            </div>
            <p style="font-size: 19px; color: var(--text-muted); margin-bottom: 40px; font-weight: 500; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);">
                Layanan aspirasi dan pengaduan sarana prasarana sekolah secara online. <br>Mari bersama wujudkan SMKN 1 Cisarua yang lebih nyaman.
            </p>
            <a href="pengaduan.php" class="btn-main">
                <i class="fa-solid fa-edit"></i> TULIS LAPORAN SEKARANG
            </a>
        </div>
    </header>

    <div class="content-body">
        <section class="grid-cards">
            <div class="card">
                <div class="card-icon" style="color: #6366f1; background: #eef2ff;"><i class="fa-solid fa-folder-open"></i></div>
                <h3>Laporan Dikirim</h3>
                <div class="number"><?php echo sprintf("%02d", $total_laporan); ?></div>
            </div>
            <div class="card">
                <div class="card-icon" style="background: #fff9db; color: #fab005;"><i class="fa-solid fa-hammer"></i></div>
                <h3>Sedang Diproses</h3>
                <div class="number"><?php echo sprintf("%02d", $proses); ?></div>
            </div>
            <div class="card">
                <div class="card-icon" style="background: #ebfbee; color: #40c057;"><i class="fa-solid fa-check-double"></i></div>
                <h3>Selesai Diatasi</h3>
                <div class="number"><?php echo sprintf("%02d", $selesai); ?></div>
            </div>
        </section>
    </div>

    <script>
        const textArray = ["<?php echo $nama; ?>", "Keluarga Besar SMKN 1 Cisarua", "Siswa Cerdas"];
        let textIndex = 0;
        let charIndex = 0;
        let isDeleting = false;

        const typewriterElement = document.getElementById("typewriter");
        
        const typeSpeed = 100;    
        const eraseSpeed = 50;   
        const delayAfterType = 2000; 

        function handleTypewriter() {
            const currentText = textArray[textIndex];
            
            if (isDeleting) {
                typewriterElement.textContent = currentText.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typewriterElement.textContent = currentText.substring(0, charIndex + 1);
                charIndex++;
            }

            let dynamicDelay = isDeleting ? eraseSpeed : typeSpeed;

            if (!isDeleting && charIndex === currentText.length) {
                isDeleting = true;
                dynamicDelay = delayAfterType; 
            } 
            else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                textIndex = (textIndex + 1) % textArray.length;
                dynamicDelay = 500; 
            }

            setTimeout(handleTypewriter, dynamicDelay);
        }

        document.addEventListener("DOMContentLoaded", () => {
            if (textArray.length) {
                setTimeout(handleTypewriter, 1000);
            }
        });
    </script>
</body>
</html>


