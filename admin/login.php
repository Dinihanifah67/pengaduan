<?php
session_start();
include 'koneksi.php';

// Cek apakah form sudah disubmit
if (isset($_POST['username']) && isset($_POST['password'])) {

    // Melindungi dari SQL Injection
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Query
    $sql = "SELECT * FROM petugas WHERE username='$username' AND password='$password'";
    $query = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        
        $_SESSION['username'] = $data['username'];
        $_SESSION['status'] = "login";
        
        header("location:dashboard.php");
        exit;
    } else {
        echo "<script>
                alert('Username atau Password tidak terdaftar di database!');
                window.location='login.php'; 
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Sistem Pengaduan Sarpras</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4a7c76; 
            --accent: #fbc02d;  
            --bg-dark: #588d87; 
            --white: #ffffff; 
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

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

        .login-box {
            background: var(--white);
            width: 100%;
            max-width: 420px;
            padding: 50px 40px;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            text-align: center;
            position: relative;
            border-bottom: 5px solid var(--accent);
        }

        .logo-circle-nav { 
            width: 90px;
            height: 90px;
            background: #fff; 
            border-radius: 50%; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            border: 4px solid var(--accent); 
            margin: -95px auto 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15); 
            z-index: 1001;
            overflow: hidden;
        }

        .logo-circle-nav img { 
            width: 70%; 
            height: 70%; 
            object-fit: contain;
        }

        .admin-badge {
            background: var(--primary);
            color: var(--accent);
            font-size: 10px;
            font-weight: 800;
            padding: 8px 18px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(74, 124, 118, 0.2);
        }

        h2 { 
            margin-bottom: 8px; 
            color: var(--primary); 
            font-size: 28px; 
            font-weight: 800;
            letter-spacing: -1px;
        }

        p.tagline { 
            font-size: 14px; 
            color: var(--text-muted); 
            margin-bottom: 35px;
            font-weight: 500;
        }

        .form-group { 
            text-align: left; 
            margin-bottom: 22px; 
        }
        
        label { 
            display: block; 
            font-size: 11px; 
            color: var(--primary); 
            margin-bottom: 10px; 
            font-weight: 800; 
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        input {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #f1f5f9;
            border-radius: 16px;
            background: #f8fafc;
            font-family: inherit;
            font-size: 14px;
            transition: all 0.3s ease;
            color: var(--text-main);
            font-weight: 600;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(74, 124, 118, 0.1);
        }

        .btn-main {
            width: 100%;
            padding: 18px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 20px rgba(74, 124, 118, 0.3);
        }

        .btn-main:hover { 
            background: var(--accent);
            color: #4d431d;
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(251, 192, 45, 0.4);
        }

        .footer-text {
            margin-top: 30px;
            font-size: 12px;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo-circle-nav">
            <img src="smk.png" alt="Logo Sekolah">
        </div>

        <div class="admin-badge">
            <span style="width: 8px; height: 8px; background: var(--accent); border-radius: 50%;"></span>
            Panel Petugas Official
        </div>
        
        <h2>Admin Login</h2>
        <p class="tagline">Otoritas pengelolaan sistem Smartcis</p>

        <!-- FORM DIUBAH ACTION KE DIRI SENDIRI -->
        <form action="" method="POST">
            <div class="form-group">
                <label>Username Petugas</label>
                <input type="text" name="username" placeholder="Masukkan ID petugas" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-main">Masuk Ke Dashboard</button>
        </form>

        <div class="footer-text"></div>
    </div>
</body>
</html>