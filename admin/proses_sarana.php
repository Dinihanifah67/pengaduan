<?php
include 'koneksi.php';

// Proses Tambah
if(isset($_POST['aksi']) && $_POST['aksi'] == 'tambah'){
    $nama = $_POST['nama_sarana'];
    $kode = $_POST['kode_lokasi'];
    
    mysqli_query($koneksi, "INSERT INTO kategori VALUES('', '$nama', '$kode')");
    header("location: manajemen_sarana.php");
}

// Proses Hapus
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori='$id'");
    header("location: manajemen_sarana.php");
}

// LOGIKA PHP (Proses Data)
if(isset($_POST['aksi'])){
    $aksi = $_POST['aksi'];
    
    if($aksi == 'tambah'){
        $nama = $_POST['nama_sarana'];
        mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
        echo "<script>window.location='manajemen_sarana.php';</script>";
    } 
    
    else if($aksi == 'edit'){
        $id = $_POST['id_kategori'];
        $nama = $_POST['nama_sarana'];
        mysqli_query($koneksi, "UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori='$id'");
        echo "<script>window.location='manajemen_sarana.php';</script>";
    }
}

// Proses Hapus
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori='$id'");
    echo "<script>window.location='manajemen_sarana.php';</script>";
}
?>

<?php
// Letakkan di bagian paling bawah file manajemen_sarana.php
include 'koneksi.php';

// Proses Tambah
if(isset($_POST['aksi']) && $_POST['aksi'] == 'tambah'){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_sarana']);
    
    // Sesuaikan jumlah kolom dengan tabel kategori Anda
    // Jika tabelnya (id_kategori, nama_kategori) gunakan ini:
    $query = "INSERT INTO kategori (nama_kategori) VALUES ('$nama')";
    
    if(mysqli_query($koneksi, $query)){
        echo "<script>alert('Data Berhasil Ditambah'); window.location='manajemen_sarana.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// Proses Edit (PENTING: Pastikan name="id_kategori" ada di input hidden)
if(isset($_POST['aksi']) && $_POST['aksi'] == 'edit'){
    $id = $_POST['id_kategori'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_sarana']);
    
    $query = "UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori='$id'";
    
    if(mysqli_query($koneksi, $query)){
        echo "<script>alert('Data Berhasil Diperbarui'); window.location='manajemen_sarana.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// Proses Hapus
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $query = "DELETE FROM kategori WHERE id_kategori='$id'";
    
    if(mysqli_query($koneksi, $query)){
        echo "<script>alert('Data Berhasil Dihapus'); window.location='manajemen_sarana.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>