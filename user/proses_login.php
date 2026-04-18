<?php 
session_start();
include 'koneksi.php';

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
$data   = mysqli_fetch_assoc($query);

if (mysqli_num_rows($query) > 0) {
    if (password_verify($password, $data['password'])) {
        
        // Simpan NISN atau NIP sebagai NIK
        $_SESSION['nik'] = ($data['role'] == 'siswa') ? $data['nisn'] : $data['nip'];

        // --- SIMPAN KE SESSION (WAJIB) ---
        $_SESSION['id_user']      = $data['id_user'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
        $_SESSION['username']     = $data['username'];
        $_SESSION['role']         = $data['role'];
        $_SESSION['telp']         = $data['telp']; // BARIS INI YANG MEMBUAT TELP MUNCUL
        $_SESSION['status']       = "login";

        header("location:home.php");
        exit();
    } else {
        header("location:login.php?pesan=gagal");
    }
} else {
    header("location:login.php?pesan=gagal");
}
?>