<?php
include "koneksi.php";

$id = $_GET['id'];

// query cara 2
$sql = "DELETE FROM mahasiswa WHERE id='$id'";
$result = mysqli_query($koneksi, $sql);

if($result){
    header("Location: ../index.php");
} else {
    echo "Error : Gagal Hapus";
    header("Location: ../index.php?status=gagal");
    // die();
}
?>