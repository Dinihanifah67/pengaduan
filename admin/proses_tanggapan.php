<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pengaduan = $_POST['id_pengaduan'];
    $status       = $_POST['status'];
    $tanggapan    = mysqli_real_escape_string($koneksi, $_POST['tanggapan']);
    $tgl_tanggapan = date('Y-m-d');
    $id_petugas   = $_SESSION['id_user']; // ID admin yang sedang login

    // 1. Update status di tabel pengaduan
    $update_status = mysqli_query($koneksi, "UPDATE pengaduan SET status = '$status' WHERE id_pengaduan = '$id_pengaduan'");

    // 2. Simpan pesan ke tabel tanggapan
    // Cek dulu apakah sudah pernah ditanggapi
    $cek = mysqli_query($koneksi, "SELECT * FROM tanggapan WHERE id_pengaduan = '$id_pengaduan'");
    
    if (mysqli_num_rows($cek) > 0) {
        $query_tanggapan = "UPDATE tanggapan SET tanggapan = '$tanggapan', tgl_tanggapan = '$tgl_tanggapan' WHERE id_pengaduan = '$id_pengaduan'";
    } else {
        $query_tanggapan = "INSERT INTO tanggapan (id_pengaduan, tgl_tanggapan, tanggapan, id_petugas) VALUES ('$id_pengaduan', '$tgl_tanggapan', '$tanggapan', '$id_petugas')";
    }

    if (mysqli_query($koneksi, $query_tanggapan)) {
        echo "<script>alert('Tanggapan berhasil disimpan!'); window.location.href='riwayat_tanggapan.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>