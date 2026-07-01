<?php
// 1. Pengaturan Koneksi Database
$host     = "localhost";
$username = "root";       // Jika di hosting asli, ganti sesuai user database Anda
$password = "";           // Jika di hosting asli, ganti sesuai password database Anda
$database = "db_jf_transport"; // Nama database Anda

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 2. Memproses Data dari Form saat Tombol Diklik
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Amankan input dari serangan SQL Injection
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $rating   = intval($_POST['rating']);
    $komentar = mysqli_real_escape_string($koneksi, $_POST['komentar']);

    // Validasi sederhana agar tidak ada input kosong
    if (!empty($nama) && !empty($rating) && !empty($komentar)) {
        $query = "INSERT INTO testimoni (nama, rating, komentar) VALUES ('$nama', '$rating', '$komentar')";
        
        if (mysqli_query($koneksi, $query)) {
            // Jika berhasil disimpan, arahkan kembali ke halaman utama dengan notifikasi sukses
            header("Location: index.php?status=sukses#testimoni");
            exit();
        } else {
            echo "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
    } else {
        header("Location: index.php?status=gagal#testimoni");
        exit();
    }
}
?>