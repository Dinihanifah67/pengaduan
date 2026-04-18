<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$query_user = mysqli_query($koneksi, "SELECT nama_lengkap FROM users WHERE id_user = '$id_user'");
$data_me = mysqli_fetch_assoc($query_user);
$nama_user = $data_me['nama_lengkap'];

// Variabel untuk menampung status notifikasi
$status = "";

if (isset($_POST['update_password'])) {
    $pw_raw = $_POST['password_baru'];
    
    if (strlen($pw_raw) < 6) {
        $status = "too_short"; // Logika asli tetap sama
    } else {
        $password_baru = password_hash($pw_raw, PASSWORD_DEFAULT);
        $query = "UPDATE users SET password = '$password_baru', updated_at = NOW() WHERE id_user = '$id_user'";
        
        if (mysqli_query($koneksi, $query)) {
            $aksi = "User telah memperbarui password secara mandiri.";
            mysqli_query($koneksi, "INSERT INTO log_aktivitas (nama_user, aksi) VALUES ('$nama_user', '$aksi')");
            $status = "success";
        } else {
            $status = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password | SMKN 1 Cisarua</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* CSS Kamu tetap sama */
        :root {
            --primary: #4a7c76; 
            --accent: #fbc02d;  
            --bg-dark: #588d87; 
            --white: #ffffff; 
            --text-main: #1e293b;
            --text-muted: #64748b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            background-image: url('https://www.transparenttextures.com/patterns/p6.png');
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .card {
            background: var(--white);
            width: 100%;
            max-width: 400px;
            padding: 50px 40px;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border-bottom: 5px solid var(--accent);
            text-align: center;
        }
        h3 { color: var(--primary); font-size: 26px; font-weight: 800; margin-bottom: 12px; letter-spacing: -0.5px; }
        p.subtitle { font-size: 14px; color: var(--text-muted); margin-bottom: 35px; font-weight: 500; line-height: 1.5; }
        .form-group { text-align: left; margin-bottom: 25px; }
        label { display: block; font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .form-control { width: 100%; padding: 16px 20px; border-radius: 16px; border: 2px solid #f1f5f9; background: #f8fafc; font-family: inherit; font-size: 14px; font-weight: 600; outline: none; transition: 0.3s; color: var(--text-main); }
        .form-control:focus { border-color: var(--primary); background: #fff; box-shadow: 0 0 0 4px rgba(74, 124, 118, 0.1); }
        .btn-update { width: 100%; padding: 18px; background: var(--primary); color: white; border: none; border-radius: 16px; font-size: 15px; font-weight: 800; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; transition: all 0.3s ease; box-shadow: 0 10px 20px rgba(74, 124, 118, 0.2); margin-top: 10px; }
        .btn-update:hover { background: var(--accent); color: #4d431d; transform: translateY(-3px); box-shadow: 0 15px 25px rgba(251, 192, 45, 0.3); }
        .btn-back { display: inline-block; margin-top: 25px; color: var(--text-muted); text-decoration: none; font-size: 13px; font-weight: 700; transition: 0.3s; border-bottom: 1px solid transparent; }
        .btn-back:hover { color: var(--primary); border-bottom: 1px solid var(--primary); }
        
        /* Customizing SweetAlert to match your theme */
        .swal2-popup {
            border-radius: 25px !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
    </style>
</head>
<body>

<div class="card">
    <h3>Ubah Password</h3>
    <p class="subtitle">Silakan masukkan password baru Anda untuk mengamankan akun.</p>

    <form action="" method="POST">
        <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="password_baru" class="form-control" required placeholder="Minimal 6 karakter">
        </div>

        <button type="submit" name="update_password" class="btn-update">
            Simpan Perubahan
        </button>
        
        <br>
        <a href="home.php" class="btn-back">Kembali ke Beranda</a>
    </form>
</div>

<script>
// Logika Notifikasi Next Level
<?php if ($status == "success"): ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Password diperbarui! Admin akan menerima laporan ini.',
        confirmButtonColor: '#4a7c76',
        timer: 3000,
        timerProgressBar: true,
    }).then(() => {
        window.location = 'home.php';
    });
<?php elseif ($status == "too_short"): ?>
    Swal.fire({
        icon: 'warning',
        title: 'Waduh...',
        text: 'Password minimal 6 karakter ya!',
        confirmButtonColor: '#fbc02d',
    });
<?php elseif ($status == "error"): ?>
    Swal.fire({
        icon: 'error',
        title: 'Oops!',
        text: 'Gagal update password, coba lagi nanti.',
        confirmButtonColor: '#e11d48',
    });
<?php endif; ?>
</script>

</body>
</html>