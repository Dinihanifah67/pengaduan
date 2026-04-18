<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Pengaduan Sarpras SMKN 1 Cisarua</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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

        /* Menyamakan Logo dengan style Navbar Dashboard */
        .logo-circle {
            width: 90px;
            height: 90px;
            margin: -95px auto 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%; 
            background: var(--white);
            border: 4px solid var(--accent);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .logo-circle img {
            width: 70%;
            height: 70%;
            object-fit: contain;
        }

        h2 { 
            margin-bottom: 10px; 
            color: var(--primary); 
            font-size: 30px; 
            font-weight: 800;
            letter-spacing: -1px;
        }

        h2 span {
            color: var(--accent);
        }

        p.tagline { 
            font-size: 15px; 
            color: var(--text-muted); 
            margin-bottom: 40px;
            font-weight: 500;
            line-height: 1.4;
        }

        .form-group { 
            text-align: left; 
            margin-bottom: 22px; 
        }
        
        label { 
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px; 
            color: var(--primary); 
            margin-bottom: 10px; 
            font-weight: 800; 
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
        }

        input {
            width: 100%;
            padding: 15px 18px 15px 50px;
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
            margin-top: 15px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 20px rgba(74, 124, 118, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-main:hover { 
            background: var(--accent);
            color: #4d431d;
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(251, 192, 45, 0.4);
        }

        .footer-text {
            margin-top: 30px;
            font-size: 12px;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Alert styling jika ada pesan error dari PHP */
        .alert {
            background: #fff1f2;
            color: #e11d48;
            padding: 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 25px;
            border: 1px solid #ffe4e6;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo-circle">
            <img src="smk.png" alt="Logo SMKN 1 Cisarua">
        </div>

        <h2>SMART<span>CIS</span></h2>
        <p class="tagline">Smart Management Sarana dan Prasarana SMKN 1 Cisarua</p>

        <?php 
        if(isset($_GET['pesan'])){
            if($_GET['pesan']=="gagal"){
                echo "<div class='alert'><i class='fa-solid fa-circle-exclamation'></i> Login gagal! Username atau password salah.</div>";
            } else if($_GET['pesan']=="logout"){
                echo "<div class='alert' style='background: #f0fdf4; color: #16a34a; border-color: #dcfce7;'><i class='fa-solid fa-circle-check'></i> Anda telah berhasil keluar.</div>";
            } else if($_GET['pesan']=="belum_login"){
                echo "<div class='alert'><i class='fa-solid fa-shield-halved'></i> Silakan login untuk mengakses halaman.</div>";
            }
        }
        ?>

        <form action="proses_login.php" method="POST">
            <div class="form-group">
                <label><i class="fa-solid fa-user"></i> Username</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-at"></i>
                    <input type="text" name="username" placeholder="Masukkan username" required>
                </div>
            </div>
            <div class="form-group">
                <label><i class="fa-solid fa-key"></i> Password</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn-main">
                Masuk Sekarang <i class="fa-solid fa-arrow-right-to-bracket"></i>
            </button>
        </form>

        <div class="footer-text">

        </div>
    </div>
</body>
</html>