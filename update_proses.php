<?php
// 1. Koneksikan ke database
require 'koneksi.php'; 

// 2. Ambil data dari form menggunakan metode POST
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

// 3. Query UPDATE untuk memperbarui data
    $sql = "UPDATE mahasiswa SET nama='$nama', nim='$nim', jenis_kelamin='$jenis_kelamin' WHERE id=$id";
    $result = mysqli_query($koneksi, $sql);
    if($result){
        header("Location: ../index.php");
    } else {
        echo "Data gagal di update";
    }
?>