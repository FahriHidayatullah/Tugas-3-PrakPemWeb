<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Speda - Update Mahasiswa</title> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img src ="Logo.png" width="40" alt="Logo Speda">
      </a>
      <a class="navbar-brand">Speda</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-3">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="tambah.php">Tambah Mahasiswa</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <h3>Update Mahasiswa</h3> 

    <!-- Form -->
    <?php
    require "proses/koneksi.php";
    $id = $_GET['id'];
    // Query
    $sql = "SELECT * FROM mahasiswa WHERE id='$id'";
    $result = mysqli_query($koneksi, $sql);
    $data = mysqli_fetch_assoc($result);
    ?>
    
    <form action="Proses/update_proses.php" method="post">
      <div class="mb-3">
        <input type="text" name="id" value="<?= $data['id']?>" hidden>
      </div>
      <div class="mb-3">
        <label class="form-label">NIM: </label>
        <input type="text" class="form-control" name="nim" placeholder="Masukkan NIM mahasiswa" value="<?= $data['nim']?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Nama: </label>
        <input type="text" class="form-control" name="nama" placeholder="Masukkan Nama mahasiswa" value="<?= $data['nama']?>" required>
      </div>
        <div class="mb-3">
          <label class="form-label">Jenis Kelamin</label><br>
              <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="Laki-laki" value="<?= $data['jenis_kelamin']?>" required>
              <label for="laki">Laki-laki</label>
              <br>
              <input class="form-check-input" type="radio" name="jenis_kelamin" id="Perempuan" value="Perempuan" value="<?= $data['jenis_kelamin']?>" required>
              <label for="perempuan">Perempuan</label>
        </div>
        <button type="submit" class="btn btn-primary">Tambah Mahasiswa</button> 
    </form>
  </div>
</body>
</html>