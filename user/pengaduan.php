<?php
session_start();
include 'koneksi.php';

// 1. Proteksi Halaman & Ambil Data Session
// Di halaman home kamu pakai $_SESSION['id_user'], kita samakan di sini
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php?pesan=belum_login");
    exit();
}

$id_user = $_SESSION['id_user'];

// AMBIL DATA TERBARU DARI DATABASE (Sesuai kodingan Home kamu)
$query_user = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id_user'");
$user_data  = mysqli_fetch_assoc($query_user);

// Definisikan variabel dari database (Kode asli kamu)
$nik      = ($user_data['role'] == 'siswa') ? $user_data['nisn'] : $user_data['nip']; 
$nama     = $user_data['nama_lengkap'];
$username = $user_data['username'];
$telp     = $user_data['telp'];
$role     = $user_data['role'];


// 2. LOGIKA PROSES (Tetap sesuai kode asli kamu)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lokasi      = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $kategori    = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $prioritas   = mysqli_real_escape_string($koneksi, $_POST['prioritas']);
    $isi_laporan = mysqli_real_escape_string($koneksi, $_POST['isi_laporan']);
    $foto_data   = $_POST['foto_data']; 

    if (!empty($foto_data)) {
        $folder_tujuan = __DIR__ . "/uploads/";
        if (!is_dir($folder_tujuan)) { mkdir($folder_tujuan, 0777, true); }

        $image_parts = explode(";base64,", $foto_data);
        $image_base64 = base64_decode($image_parts[1]);
        
        $nama_baru = time() . '_' . uniqid() . '.jpg';
        $target_file = $folder_tujuan . $nama_baru;

        if (file_put_contents($target_file, $image_base64)) {
            $tgl    = date('Y-m-d');
            $status = '0';

            // Query disesuaikan dengan tabel data_pengaduan
            $query = "INSERT INTO data_pengaduan (tgl_pengaduan, nik, lokasi, kategori, prioritas, isi_laporan, foto, status) 
                      VALUES ('$tgl', '$nik', '$lokasi', '$kategori', '$prioritas', '$isi_laporan', '$nama_baru', '$status')";
            
          if (mysqli_query($koneksi, $query)) {
                // Tampilan Sukses pake SweetAlert2
                echo "
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    setTimeout(function() {
                        Swal.fire({
                            title: 'Laporan Terkirim!',
                            text: 'Terima kasih atas laporannya, akan segera kami proses.',
                            icon: 'success',
                            background: '#ffffff',
                            confirmButtonColor: '#4a7c76',
                            confirmButtonText: 'Mantap!',
                            showClass: { popup: 'animate__animated animate__fadeInDown' },
                            hideClass: { popup: 'animate__animated animate__fadeOutUp' }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = 'riwayat.php';
                            }
                        });
                    }, 100);
                </script>";
                exit;
            } else {
                // Tampilan Error pake SweetAlert2
                echo "
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire({
                        title: 'Waduh, Gagal!',
                        text: 'Ada masalah pas kirim data: " . mysqli_error($koneksi) . "',
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                </script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan | SMKN 1 Cisarua</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
   <style>
    :root {
        --primary: #4a7c76; 
        --accent: #fbc02d;  
        --bg-dark: #588d87; 
        --white: #ffffff; 
        --text-main: #1e293b;
        --text-muted: #f1f5f9;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    
    body { 
        font-family: 'Plus Jakarta Sans', sans-serif; 
        background-color: var(--bg-dark); 
        background-image: url('https://www.transparenttextures.com/patterns/p6.png');
        color: var(--text-main); 
        line-height: 1.6; 
        overflow-x: hidden; 
    }

    /* --- NAVBAR STYLE (SAMA DENGAN HALAMAN UTAMA) --- */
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
        width: 80px; 
        height: 80px; 
        background: #fff; 
        border-radius: 50%; 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        border: 3px solid var(--accent); 
        position: absolute; 
        top: 5px; 
        left: 0;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15); 
        z-index: 1001;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .logo-circle-nav img { 
        width: 65px; 
        height: 65px; 
        object-fit: contain;
        transition: transform 0.4s ease;
    }

    .logo-text { 
        font-size: 22px; 
        font-weight: 800; 
        color: var(--primary); 
        letter-spacing: -0.5px; 
        margin-left: 85px; 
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
    .avatar-small { 
        width: 32px; height: 32px; background: var(--primary); color: white; 
        border-radius: 50%; display: flex; justify-content: center; 
        align-items: center; font-weight: 800; font-size: 14px; 
    }

    .profile-dropdown { position: relative; }
    .dropdown-content {
        display: none; position: absolute; right: 0; top: calc(100% + 10px);
        background: var(--white); min-width: 240px; border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2); padding: 10px; z-index: 100;
    }
    .profile-dropdown:hover .dropdown-content { display: block; }
    .dropdown-content a { color: var(--primary) !important; padding: 12px; display: block; text-decoration: none; border-radius: 8px; font-size: 14px; font-weight: 600; }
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

    /* --- PAGE CONTENT STYLE (TETAP SESUAI KODE KEDUA) --- */
    .page-header { padding: 60px 8% 100px; text-align: center; color: var(--white); }
    .page-header h1 { font-size: 42px; font-weight: 800; }
    
    .container { max-width: 850px; margin: -60px auto 80px; padding: 0 20px; }
    .form-card { background: var(--white); padding: 40px; border-radius: 25px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
    
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .full-width { grid-column: span 2; }

    label { display: block; font-weight: 800; font-size: 11px; margin-bottom: 8px; color: var(--primary); text-transform: uppercase; }
    input, select, textarea { width: 100%; padding: 12px; border: 1.5px solid #e2e8f0; border-radius: 12px; font-family: inherit; }

    .camera-container {
        position: relative; width: 100%; max-width: 400px; margin: 15px auto;
        border-radius: 20px; overflow: hidden; background: #000; aspect-ratio: 4/3;
        border: 4px solid #f1f5f9; box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    #webcam-view, #photo-preview { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); }
    #photo-preview { display: none; }
    
    .camera-controls { display: flex; justify-content: center; gap: 10px; margin-top: 15px; }
    .btn-cam { padding: 10px 20px; border-radius: 50px; border: none; font-weight: 800; cursor: pointer; font-size: 12px; display: flex; align-items: center; gap: 8px; }
    .btn-capture { background: var(--primary); color: white; }
    .btn-retake { background: #ef4444; color: white; display: none; }

    .btn-submit {
        background: var(--accent); color: #4d431d; padding: 18px; border: none; border-radius: 50px;
        width: 100%; font-weight: 800; font-size: 15px; cursor: pointer; margin-top: 25px; transition: 0.3s;
    }
    .btn-submit:hover { opacity: 0.9; transform: translateY(-2px); }

    .category-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 10px; margin-top: 8px; }
    .category-item { padding: 12px; background: #f8fafc; border: 2px solid #f1f5f9; border-radius: 15px; text-align: center; cursor: pointer; font-size: 13px; font-weight: 600; transition: 0.2s; }
    .category-item.active { background: var(--primary); color: white; border-color: var(--primary); }
    #real-category-select { display: none; }

    .anonim-box {
        display: flex; align-items: center; gap: 12px; background: #f1f5f9; padding: 15px; border-radius: 15px;
        margin-top: 10px; border: 1px dashed #cbd5e1; cursor: pointer;
    }
    .anonim-label strong { color: #334155; font-size: 14px; display: block; }
    .anonim-label span { font-size: 11px; color: #64748b; }

    input[readonly] { background-color: #f1f5f9; cursor: not-allowed; color: #64748b; }

    @media (max-width: 992px) { 
        .nav-links { display: none; }
        .logo-circle-nav { width: 60px; height: 60px; top: 10px; }
        .logo-circle-nav img { width: 35px; height: 35px; }
        .logo-text { margin-left: 75px; font-size: 18px; }
        .form-grid { grid-template-columns: 1fr; }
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
            <a href="pengaduan.php" style="color: var(--primary);">Buat Pengaduan</a>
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

    <header class="page-header">
        <h1>Form <span>Pengaduan</span></h1>
        <p>Ambil foto kerusakan secara langsung menggunakan kamera.</p>
    </header>

    <div class="container">
        <div class="form-card">
            <form id="form-pengaduan" action="" method="POST">
                <div class="form-grid">
                    
                    <div class="form-group full-width">
                        <label><i class="fa-solid fa-user"></i> Nama Pelapor</label>
                        <input type="text" value="<?= $nama; ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-solid fa-map-pin"></i> Lokasi</label>
                        <input type="text" name="lokasi" placeholder="Contoh: Lab RPL" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fa-solid fa-warning"></i> Prioritas</label>
                        <select name="prioritas">
                            <option value="Rendah">Rendah</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Berat">Berat</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label><i class="fa-solid fa-list"></i> Kategori</label>
                        <select name="kategori" id="real-category-select" required>
                            <option value="">Pilih</option>
                            <?php
                            $sql_kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                            while($k = mysqli_fetch_array($sql_kat)){
                                echo "<option value='".$k['nama_kategori']."'>".$k['nama_kategori']."</option>";
                            }
                            ?>
                        </select>
                        <div class="category-grid">
                            <?php
                            mysqli_data_seek($sql_kat, 0);
                            while($k = mysqli_fetch_array($sql_kat)){
                                echo "<div class='category-item' onclick='setCategory(\"".$k['nama_kategori']."\", this)'><span>".$k['nama_kategori']."</span></div>";
                            }
                            ?>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label><i class="fa-solid fa-camera"></i> Foto Bukti (Ambil Gambar)</label>
                        <div class="camera-container">
                            <video id="webcam-view" autoplay playsinline></video>
                            <canvas id="photo-canvas" style="display:none;"></canvas>
                            <img id="photo-preview" src="">
                        </div>
                        
                        <input type="hidden" name="foto_data" id="foto-data-input">
                        
                        <div class="camera-controls">
                            <button type="button" id="btn-capture" class="btn-cam btn-capture">
                                <i class="fa-solid fa-camera"></i> AMBIL FOTO
                            </button>
                            <button type="button" id="btn-retake" class="btn-cam btn-retake">
                                <i class="fa-solid fa-rotate"></i> ULANGI
                            </button>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label><i class="fa-solid fa-pencil"></i> Deskripsi</label>
                        <textarea name="isi_laporan" rows="4" placeholder="Jelaskan detail kerusakan..." required></textarea>
                    </div>

                    <div class="form-group full-width">
                        <label><i class="fa-solid fa-shield-halved"></i> Privasi Laporan</label>
                        <label class="anonim-box" for="anonim">
                            <input type="checkbox" name="anonim" id="anonim" value="1">
                            <div class="anonim-label">
                                <strong>Kirim sebagai Anonim</strong>
                                <span>Nama Anda akan disembunyikan dari petugas.</span>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-paper-plane"></i> KIRIM LAPORAN SEKARANG
                </button>
            </form>
        </div>
    </div>

    <script>
        // Script kamera tetap sama dengan kode asli kamu
        const video = document.getElementById('webcam-view');
        const canvas = document.getElementById('photo-canvas');
        const preview = document.getElementById('photo-preview');
        const btnCapture = document.getElementById('btn-capture');
        const btnRetake = document.getElementById('btn-retake');
        const inputFoto = document.getElementById('foto-data-input');

        async function setupCamera() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { facingMode: "environment" }, 
                    audio: false 
                });
                video.srcObject = stream;
            } catch (err) {
                alert("Izin kamera ditolak atau tidak ditemukan.");
            }
        }
        setupCamera();

        btnCapture.addEventListener('click', () => {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const context = canvas.getContext('2d');
            context.translate(canvas.width, 0);
            context.scale(-1, 1);
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            const dataUrl = canvas.toDataURL('image/jpeg');
            preview.src = dataUrl;
            inputFoto.value = dataUrl;

            video.style.display = 'none';
            preview.style.display = 'block';
            btnCapture.style.display = 'none';
            btnRetake.style.display = 'flex';
        });

        btnRetake.addEventListener('click', () => {
            video.style.display = 'block';
            preview.style.display = 'none';
            btnCapture.style.display = 'flex';
            btnRetake.style.display = 'none';
            inputFoto.value = "";
        });

        function setCategory(value, element) {
            document.getElementById('real-category-select').value = value;
            document.querySelectorAll('.category-item').forEach(c => c.classList.remove('active'));
            element.classList.add('active');
        }
    </script>
</body>
</html>