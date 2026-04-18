<?php
session_start();
include 'koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../login.php?pesan=belum_login");
    exit();
}

/** * TAMBAHAN LOG AKTIVITAS */
mysqli_query($koneksi, "INSERT INTO log_aktivitass (nama_user, aksi) VALUES ('admin', 'Memantau halaman Riwayat Tanggapan perbaikan sarana')");

// Query JOIN
$query = mysqli_query($koneksi, "SELECT tanggapanya.*, data_pengaduan.nik, data_pengaduan.isi_laporan, data_pengaduan.foto, data_pengaduan.foto_after 
                                 FROM tanggapanya 
                                 JOIN data_pengaduan ON tanggapanya.id_pengaduan = data_pengaduan.id_pengaduan 
                                 ORDER BY tanggapanya.id_tanggapan DESC");

if (!$query) {
    die("Query Gagal: " . mysqli_error($koneksi));
}
$query_log = mysqli_query($koneksi, "SELECT * FROM log_aktivitass ORDER BY waktu DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Tanggapan | Admin Sarpras</title>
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
            --warning: #f59e0b;
            --success: #10b981;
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

        /* --- MAIN CONTENT (MATCHED TO DASHBOARD) --- */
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
            content: '✨';
            position: absolute;
            right: 20px;
            bottom: -10px;
            font-size: 100px;
            opacity: 0.1;
            transform: rotate(-15deg);
        }
        .welcome-box h2 { font-size: 32px; font-weight: 800; margin-bottom: 8px; }
        .welcome-box p { opacity: 0.9; font-weight: 500; font-size: 16px; }

        /* --- FILTER SECTION --- */
        .filter-container { 
            background: white; padding: 25px; border-radius: 25px; 
            margin-bottom: 30px; box-shadow: 0 10px 20px rgba(0,0,0,0.02); 
            display: flex; gap: 20px; align-items: flex-end; flex-wrap: wrap; 
            border: 1px solid #f1f5f9;
        }
        .filter-group { display: flex; flex-direction: column; gap: 8px; }
        .filter-label { font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 1px; }
        .filter-input { 
            padding: 14px; border-radius: 15px; border: 1px solid #f1f5f9; 
            background: #f8fafc; font-family: inherit; font-size: 13px; outline: none; transition: 0.3s; 
        }
        .filter-input:focus { background: white; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(74, 124, 118, 0.1); }
        
        .btn-premium { 
            background: var(--primary); color: white; padding: 12px 20px; 
            border-radius: 15px; text-decoration: none; font-size: 13px; font-weight: 700; 
            transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; border: none; cursor: pointer; 
        }
        .btn-premium:hover { background: var(--accent); color: #4d431d; transform: translateY(-3px); }

        /* --- CONTENT CARD & TABLE (Matched to Simple Table Style) --- */
        .content-card { 
            background: var(--white); border-radius: 30px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.03); padding: 35px; 
            border: 1px solid #f1f5f9; 
        }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .card-header h3 { font-size: 20px; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 12px; }
        .card-header h3 i { color: var(--accent); }

        .simple-table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
        .simple-table th { text-align: left; padding: 10px 20px; font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; font-weight: 800; }
        .simple-table td { padding: 20px; font-size: 14px; background: #fff; transition: 0.3s; vertical-align: middle; }
        
        .simple-table tr td:first-child { border-radius: 20px 0 0 20px; border-left: 1px solid #f1f5f9; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; }
        .simple-table tr td:last-child { border-radius: 0 20px 20px 0; border-right: 1px solid #f1f5f9; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; }
        .simple-table tr:hover td { background: #f8fafc; border-color: var(--primary); }

        /* --- PHOTO BOX --- */
        .img-wrapper { display: flex; gap: 8px; }
        .img-container { 
            width: 70px; height: 55px; border-radius: 12px; 
            overflow: hidden; border: 2px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.08); 
            background: #eee; position: relative; transition: 0.3s; 
        }
        .img-container:hover { transform: scale(1.15); z-index: 10; }
        .img-thumb { width: 100%; height: 100%; object-fit: cover; cursor: pointer; }
        .img-label { 
            position: absolute; bottom: 0; background: rgba(0,0,0,0.6); 
            color: white; width: 100%; font-size: 7px; text-align: center; 
            padding: 2px 0; font-weight: 700; text-transform: uppercase;
        }

        /* --- STATUS BADGES (Matched to Dashboard) --- */
        .badge-status { 
            padding: 6px 14px; border-radius: 10px; font-size: 11px; font-weight: 800; 
            display: inline-flex; align-items: center; gap: 6px; text-transform: uppercase;
        }
        .badge-status::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        
        .status-proses { background: #fffbeb; color: #d97706; }
        .status-selesai { background: #f0fdf4; color: #16a34a; }

        .estimasi-badge { background: #eff6ff; color: #2563eb; padding: 6px 12px; border-radius: 10px; font-weight: 800; font-size: 11px; }

        .tgl-val { font-weight: 700; color: var(--primary); display: block; }
        .tgl-sub { color: var(--text-muted); font-size: 11px; }

        .pelapor-info { font-weight: 700; color: #1e293b; display: block; }
        .pelapor-nik { font-size: 12px; color: var(--text-muted); font-weight: 500; }

        /* --- OVERLAY --- */
        #img-overlay { 
            position:fixed; top:0; left:0; width:100%; height:100%; 
            background:rgba(15, 23, 42, 0.9); display:none; align-items:center; 
            justify-content:center; z-index:3000; backdrop-filter: blur(5px); cursor: zoom-out; 
        }
        #img-overlay img { max-width:80%; max-height:80%; border-radius:20px; border:5px solid rgba(255,255,255,0.1); }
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
            <li class="active"><a href="riwayat_tanggapan.php"><i class="fa-solid fa-history"></i> Riwayat Tanggapan</a></li>
            <li><a href="user.php"><i class="fa-solid fa-user-gear"></i> Manajemen User</a></li>
            <li><a href="manajemen_sarana.php"><i class="fa-solid fa-cubes"></i> Manajemen Sarana</a></li>
            <li><a href="laporan_export.php"><i class="fa-solid fa-file-export"></i> Cetak Laporan</a></li>
            <li><a href="log_aktivitas.php"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Aktivitas</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="login.php" class="logout-card"><i class="fa-solid fa-sign-out-alt"></i> Keluar Sistem</a>
        </div>
    </aside>

    <div class="main-content">
        <div class="welcome-box">
            <h2>Riwayat Tanggapan </h2>
            <p>Pantau semua proses perbaikan sarana yang telah diberikan tanggapan.</p>
        </div>

        <div class="filter-container">
            <div class="filter-group">
                <label class="filter-label">Rentang Tanggal</label>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <input type="date" id="start-date" class="filter-input">
                    <span style="color: var(--text-muted); font-weight: bold;">-</span>
                    <input type="date" id="end-date" class="filter-input">
                </div>
            </div>
            <div class="filter-group" style="flex-grow: 1;">
                <label class="filter-label">Cari Data</label>
                <input type="text" id="search-input" class="filter-input" placeholder="Cari NIK atau Isi Laporan...">
            </div>
            <div style="display: flex; gap: 10px;">
                <button onclick="filterTable()" class="btn-premium">
                    <i class="fa-solid fa-magnifying-glass"></i> Filter
                </button>
                <button onclick="resetFilter()" style="background: #e2e8f0; color: #475569;" class="btn-premium">
                    <i class="fa-solid fa-rotate-left"></i>
                </button>
            </div>
        </div>

        <div class="content-card">
            <div class="card-header">
                <h3><i class="fa-solid fa-clock-rotate-left"></i> Log Data Tanggapan</h3>
            </div>
            <table class="simple-table" id="tanggapanTable">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Waktu</th>
                        <th>Pelapor</th>
                        <th>Isi Tanggapan</th>
                        <th>Estimasi</th>
                        <th>Foto</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if (mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) { 
                    ?>
                    <tr class="report-row">
                        <td style="font-weight: 800; color: var(--text-muted);"><?= $no++; ?></td>
                        <td>
                            <span class="tgl-val"><?= date('d/m/Y', strtotime($row['tgl_tanggapan'])); ?></span>
                            <span class="tgl-sub"><?= date('H:i', strtotime($row['tgl_tanggapan'])); ?> WIB</span>
                        </td>
                        <td>
                            <span class="pelapor-info">User (<?= $row['nik']; ?>)</span>
                            <span class="pelapor-nik"><?= (strlen($row['isi_laporan']) > 30) ? substr($row['isi_laporan'], 0, 30).'...' : $row['isi_laporan']; ?></span>
                        </td>
                        <td style="color: #475569; font-style: italic; max-width: 200px;">
                            "<?= $row['tanggapan']; ?>"
                        </td>
                        <td>
                            <?php if(!empty($row['estimasi_hari'])): ?>
                                <span class="estimasi-badge">
                                    <i class="fa-solid fa-calendar-day"></i> <?= $row['estimasi_hari']; ?> Hari
                                </span>
                            <?php else: ?>
                                <span style="color: #cbd5e1;">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="img-wrapper">
                                <div class="img-container">
                                    <img src="../user/uploads/<?= $row['foto']; ?>" class="img-thumb" alt="Before" onclick="showImage(this.src)">
                                    <div class="img-label">Before</div>
                                </div>
                                <?php if (!empty($row['foto_after'])) : ?>
                                    <div class="img-container" style="border-color: var(--primary);">
                                        <img src="../uploads/<?= $row['foto_after']; ?>" class="img-thumb" alt="After" onclick="showImage(this.src)">
                                        <div class="img-label" style="background: var(--primary);">After</div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge-status status-<?= $row['status']; ?>">
                                <?= $row['status']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else { ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 50px;">
                                <i class="fa-solid fa-folder-open" style="font-size: 40px; color: #cbd5e1;"></i>
                                <p style="color: #94a3b8; margin-top: 10px;">Belum ada riwayat tanggapan.</p>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="img-overlay" onclick="this.style.display='none'">
        <img id="overlay-img" src="" alt="Preview">
    </div>

    <script>
        function filterTable() {
            const startDate = document.getElementById('start-date').value;
            const endDate = document.getElementById('end-date').value;
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const rows = document.querySelectorAll('.report-row');

            rows.forEach(row => {
                const dateText = row.querySelector('.tgl-val').innerText.trim();
                const dateParts = dateText.split('/');
                const rowDate = new Date(`${dateParts[2]}-${dateParts[1]}-${dateParts[0]}`);
                const rowText = row.innerText.toLowerCase();

                let dateMatch = true;
                if (startDate && endDate) {
                    const start = new Date(startDate);
                    const end = new Date(endDate);
                    start.setHours(0,0,0,0);
                    end.setHours(23,59,59,999);
                    dateMatch = (rowDate >= start && rowDate <= end);
                }

                const searchMatch = rowText.includes(searchTerm);
                row.style.display = (dateMatch && searchMatch) ? "" : "none";
            });
        }

        function resetFilter() {
            document.getElementById('start-date').value = "";
            document.getElementById('end-date').value = "";
            document.getElementById('search-input').value = "";
            document.querySelectorAll('.report-row').forEach(row => row.style.display = "");
        }

        document.getElementById('search-input').addEventListener('keyup', filterTable);

        function showImage(src) {
            const overlay = document.getElementById('img-overlay');
            const img = document.getElementById('overlay-img');
            img.src = src;
            overlay.style.display = 'flex';
        }
    </script>
</body>
</html>