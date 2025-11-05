<?php
    // koneksi ke database
    include "proses/koneksi.php";
    $sql = "SELECT * FROM mahasiswa";

    if(isset($_GET['cari']))
    {
        $cari_nama = $_GET['cari'];
        $sql = "SELECT * FROM mahasiswa WHERE nama LIKE '%$cari_nama%'";
    }
    $result = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Speda - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>

  <!-- Navbar -->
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
            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="tambah.php">Tambah Mahasiswa</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

<div class="container mt-4">
    <h3>Daftar Mahasiswa</h3>

    <!-- Search -->
        <div class="row mb-3">
            <form class="d-flex" method="get" action="index.php">
                <input type="text" class="form-control" placeholder="Cari mahasiswa" type="search" name="cari" aria-label="Search">
                <button class="btn btn-outline-secondary" type="submit" style="background-color: white;">Cari</button>
            </form>
        </div>


<!-- Tabel data mahasiswa -->
        <table class="table table-striped-columns">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Gender</th>
                <th>Action</th>
            </tr>
            <!-- loop -->
            <?php if (mysqli_num_rows($result) > 0) : ?>
                <?php
                    $i = 1;
                    while($data = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $data['nama'] ?></td>
                    <td><?= $data['nim'] ?></td> 
                    <td><?= $data['jenis_kelamin'] ?></td> 
                    <td>
                        <button type="button" class="btn btn-primary"><a href="update.php?id=<?= $data['id'] ?>" style="color:white; text-decoration:none; ">Update</a></button>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-nama="<?= $data['nama'];?>" data-id="<?= $data['id'];?>">Delete</button>
                    </td>
                </tr>
                <?php endwhile ?>
            <?php else : ?>
            <tr>
                <td colspan="5" style="text-align: center;">Tidak Ada Data !</td>
            </tr>
            <?php endif; ?>
            <!-- END LOOP -->
        </table>
</div>

    <!-- Modal Bagian Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                        <h5 class="modal-title" id="deleteModal">Hapus Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah anda yakin ingin menghapus mahasiswa dengan nama <span id="namaMahasiswa" style="font-weight: bold;"></span> ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger"><a href="proses/hapus_proses.php" style="text-decoration: none; color: white;">Hapus</a></button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const deleteModal = document.getElementById('deleteModal');
deleteModal.addEventListener('show.bs.modal', function (event) {
  // tombol yang memicu modal
  const button = event.relatedTarget;

  // ambil data dari atribut data-nama dan data-id
  const nama = button.getAttribute('data-nama');
  const id = button.getAttribute('data-id');

  // tampilkan nama di dalam modal
  const namaElement = deleteModal.querySelector('#namaMahasiswa');
  namaElement.textContent = nama;

  // ubah link tombol hapus agar sesuai ID
  const hapusButton = deleteModal.querySelector('.btn-danger a');
  hapusButton.href = 'proses/hapus_proses.php?id=' + id;
});
</script>


</body>
</html>