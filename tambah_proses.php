<?php
// 1. Koneksikan ke database
// Pastikan path koneksi.php sudah benar relatif terhadap lokasi file ini
include 'koneksi.php'; 

// 2. Ambil data dari form menggunakan metode POST
$nim   = $_POST['nim'];
$nama    = $_POST['nama'];
$jenis_kelamin = $_POST['jenis_kelamin'];

// 3. Query INSERT untuk menyimpan data ke tabel mahasiswa
$sql = "INSERT INTO mahasiswa (nim, nama, jenis_kelamin) VALUES (?, ?, ?)";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("sss", $nim, $nama, $jenis_kelamin);


// 4. Jalankan query
if ($stmt->execute()) {
    header("Location: ../index.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$koneksi->close();
exit;
?>