<?php
// variabel / paraneter
$host = "localhost";
$port = 3306;
$username = "root";
$password = "";
$database = "upnyk"; //ganti dengan database mu

// mysql connect
$koneksi = new mysqli($host, $username, $password, $database, $port);

// control handler
if($koneksi)
{
    // echo "koneksi berhasil";
} else {
    echo "koneksi gagal";
    die;
}

?>