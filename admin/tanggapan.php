<?php
session_start();
include 'koneksi.php';

// ==============================
// ✅ PROSES SIMPAN (KODE PHP ASLI AMAN)
// ==============================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pengaduan = $_POST['id_pengaduan'];
    $status       = $_POST['status'];
    $tanggapan    = $_POST['tanggapan'];
    
    // Logika agar estimasi_hari terisi 0 jika status selesai (biar riwayat gak kosong)
    $estimasi_hari = (isset($_POST['estimasi_hari']) && $_POST['estimasi_hari'] !== '') ? $_POST['estimasi_hari'] : 0; 

    if (isset($_POST['foto_after']) && $_POST['foto_after'] != '') {
        $foto_after = $_POST['foto_after'];
        $foto_after = str_replace('data:image/jpeg;base64,', '', $foto_after);
        $foto_after = str_replace(' ', '+', $foto_after);
        $data_foto = base64_decode($foto_after);
        $nama_file = 'after_' . time() . '.jpg';
        file_put_contents('../uploads/' . $nama_file, $data_foto);
        mysqli_query($koneksi, "UPDATE data_pengaduan SET foto_after='$nama_file' WHERE id_pengaduan='$id_pengaduan'");
    }

    mysqli_query($koneksi, "INSERT INTO tanggapanya (id_pengaduan, tanggapan, status, estimasi_hari) 
                            VALUES ('$id_pengaduan', '$tanggapan', '$status', '$estimasi_hari')");

    mysqli_query($koneksi, "UPDATE data_pengaduan SET status='$status' WHERE id_pengaduan='$id_pengaduan'");

    // Redirect ke halaman riwayat dengan flag sukses
    header("Location: riwayat_tanggapan.php?status=success");
    exit();
}

// Proteksi Login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../login.php?pesan=belum_login");
    exit();
}

$id_pengaduan = $_GET['id'];
$query_data = mysqli_query($koneksi, "SELECT * FROM data_pengaduan WHERE id_pengaduan = '$id_pengaduan'");
$data = mysqli_fetch_array($query_data);

if (mysqli_num_rows($query_data) < 1) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='admin_pengaduan.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beri Tanggapan | Admin Sarpras</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary: #4a7c76; 
            --accent: #fbc02d;  
            --bg-body: #f4f7f6;
            --white: #ffffff;
            --text-muted: #94a3b8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); color: #1e293b; padding: 40px; }

        .main-wrapper { max-width: 1100px; margin: 0 auto; }
        .page-header { margin-bottom: 30px; display: flex; align-items: center; gap: 20px; }
        .btn-back { width: 45px; height: 45px; border-radius: 14px; background: var(--white); display: flex; align-items: center; justify-content: center; color: var(--primary); text-decoration: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: 0.3s; }
        .btn-back:hover { background: var(--primary); color: white; transform: translateX(-5px); }
        .page-header h2 { font-size: 26px; font-weight: 800; color: var(--primary); }

        .grid-container { display: grid; grid-template-columns: 1fr 1.2fr; gap: 25px; }
        .card { background: var(--white); padding: 30px; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.03); border: 1px solid rgba(226, 232, 240, 0.5); }
        .card h3 { font-size: 18px; font-weight: 800; color: var(--primary); margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #f8fafc; }

        .info-box { margin-bottom: 20px; }
        .info-box label { display: block; font-size: 11px; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 6px; }
        .info-box p { font-weight: 600; color: #334155; }
        .img-laporan { width: 100%; border-radius: 20px; border: 5px solid #f1f5f9; margin-top: 10px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 8px; color: #475569; }
        select, textarea, input[type="number"] { width: 100%; padding: 14px; border-radius: 15px; border: 2px solid #f1f5f9; outline: none; background: #f8fafc; font-family: inherit; transition: 0.3s; }
        select:focus, textarea:focus, input[type="number"]:focus { border-color: var(--primary); background: white; }

        .camera-wrapper { background: #000; border-radius: 20px; overflow: hidden; margin-bottom: 15px; }
        #preview { width: 100%; border-radius: 20px; border: 4px solid var(--accent); display: none; margin-top: 15px; }

        .btn-capture { background: #f1f5f9; width: 100%; padding: 14px; border-radius: 15px; border: none; font-weight: 700; cursor: pointer; transition: 0.3s; }
        .btn-submit { background: var(--primary); color: white; width: 100%; padding: 18px; border-radius: 18px; border: none; font-weight: 800; cursor: pointer; transition: 0.3s; font-size: 15px; }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(74, 124, 118, 0.2); }

        #estimasi_section { transition: 0.3s; }

        @media (max-width: 850px) { .grid-container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div class="main-wrapper">
    <header class="page-header">
        <a href="pengaduan.php" class="btn-back"><i class="fa-solid fa-chevron-left"></i></a>
        <h2> Tanggapan Admin</h2>
    </header>

    <div class="grid-container">
        <div class="card">
            <h3><i class="fa-solid fa-file-invoice"></i> Data Laporan</h3>
            <div class="info-box"><label>NIK Pelapor</label><p><?= $data['nik']; ?></p></div>
            <div class="info-box"><label>Lokasi</label><p><?= $data['lokasi']; ?></p></div>
            <div class="info-box"><label>Isi Keluhan</label><p><?= $data['isi_laporan']; ?></p></div>
            <div class="info-box"><label>Foto Bukti</label><img src="../user/uploads/<?= $data['foto']; ?>" class="img-laporan"></div>
        </div>

        <div class="card">
            <h3><i class="fa-solid fa-comment-dots"></i> Beri Respon</h3>
            <form method="POST" id="formTanggapan">
                <input type="hidden" name="id_pengaduan" value="<?= $data['id_pengaduan']; ?>">

                <div class="form-group">
                    <label>Update Status</label>
                    <select name="status" id="statusSelect" onchange="toggleEstimasi()">
                        <option value="proses" <?= $data['status'] == 'proses' ? 'selected' : ''; ?>>⏳ Sedang Diproses</option>
                        <option value="selesai" <?= $data['status'] == 'selesai' ? 'selected' : ''; ?>>✅ Berhasil Diperbaiki</option>
                    </select>
                </div>

                <div class="form-group" id="estimasi_section">
                    <label>Estimasi (Hari)</label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input type="number" name="estimasi_hari" id="estimasi_input" placeholder="0" min="0">
                        <span style="font-weight: 800; color: var(--primary);">HARI</span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Tanggapan Admin</label>
                    <textarea name="tanggapan" placeholder="Tuliskan pesan solusi..." required style="height: 100px; resize: none;"></textarea>
                </div>

                <div class="form-group">
                    <label>Foto Bukti Perbaikan</label>
                    <div class="camera-wrapper">
                        <video id="camera" autoplay playsinline style="width:100%;"></video>
                    </div>
                    <button type="button" class="btn-capture" id="btnCapture" onclick="ambilFoto()">
                        <i class="fa-solid fa-camera"></i> Ambil Foto Perbaikan
                    </button>
                    <canvas id="canvas" style="display:none;"></canvas>
                    <img id="preview">
                    <input type="hidden" name="foto_after" id="foto_after">
                </div>

                <button type="submit" class="btn-submit">KIRIM SEKARANG</button>
            </form>
        </div>
    </div>
</div>

<script>
    // --- 1. LOGIKA ESTIMASI HARI ---
    function toggleEstimasi() {
        const status = document.getElementById('statusSelect').value;
        const section = document.getElementById('estimasi_section');
        const input = document.getElementById('estimasi_input');

        if (status === 'selesai') {
            section.style.opacity = '0.5';
            section.style.pointerEvents = 'none';
            input.value = '0'; // Set default 0 agar riwayat tidak kosong
            input.removeAttribute('required');
        } else {
            section.style.opacity = '1';
            section.style.pointerEvents = 'all';
            input.value = ''; 
            input.setAttribute('required', 'required');
        }
    }
    window.onload = toggleEstimasi;

    // --- 2. LOGIKA KAMERA & NOTIFIKASI FRONTEND ---
    const video = document.getElementById('camera');
    const canvas = document.getElementById('canvas');
    const preview = document.getElementById('preview');
    const inputFoto = document.getElementById('foto_after');
    const btnCapture = document.getElementById('btnCapture');

    navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
        .then(stream => { video.srcObject = stream; })
        .catch(err => { console.error("Akses kamera ditolak", err); });

    function ambilFoto() {
        const ctx = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0);
        const dataURL = canvas.toDataURL('image/jpeg');
        
        preview.src = dataURL;
        preview.style.display = "block";
        inputFoto.value = dataURL;

        // Feedback visual pada tombol
        btnCapture.style.background = "#d1fae5";
        btnCapture.style.color = "#065f46";
        btnCapture.innerHTML = '<i class="fa-solid fa-check-circle"></i> Gambar Berhasil Diambil!';

        // Notifikasi Frontend (Toast)
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
        Toast.fire({
            icon: 'success',
            title: 'Foto tersimpan di form!'
        });
    }

    // --- 3. NOTIFIKASI SAAT BERHASIL SIMPAN ---
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('status') === 'success') {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Tanggapan sudah terkirim ke sistem.',
            confirmButtonColor: '#4a7c76'
        });
    }
</script>
</body>
</html>