<?php
session_start();
include '../includes/koneksi.php';
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit; }

//tambah data
if(isset($_POST['tambah'])){
  $nama = $_POST['nama'];
  $jurusan = $_POST['jurusan'];
  mysqli_query($koneksi, "INSERT INTO siswa (nama, jurusan) VALUES ('$nama', '$jurusan')");
}

//hapus data
if(isset($_GET['hapus'])){
  $id = $_GET['hapus'];
  mysqli_query($koneksi, "DELETE FROM siswa WHERE id=$id");
}

// Ambil data untuk edit
$editData = null;
if(isset($_GET['edit'])){
  $id = $_GET['edit'];
  $editData = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM siswa WHERE id=$id"));
}

// Update data
if(isset($_POST['update'])){
  $id    = $_POST['id'];
  $nama  = $_POST['nama'];
  $jurusan = $_POST['jurusan'];
  mysqli_query($koneksi, "UPDATE siswa SET nama='$nama', jurusan='$jurusan' WHERE id=$id");
  header("Location: siswa.php"); exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM siswa");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    .table th {
      background-color: #0d6efd;
      color: white;
    }
    .btn {
      border-radius: 8px;
    }
  </style>
</head>
<body>
  <div class="container mt-5">

    <!-- Judul Halaman -->
    <div class="text-center mb-4">
      <h2>👩‍🎓 Kelola Data Siswa</h2>
      <p class="text-muted">Tambah, lihat, dan hapus data siswa dengan mudah</p>
    </div>

    <!-- Navigasi -->
    <div class="mb-4 text-center">
      <a href="guru.php" class="btn btn-primary me-2">👨‍🏫 Kelola Guru</a>
      <a href="siswa.php" class="btn btn-success me-2">👩‍🎓 Kelola Siswa</a>
      <a href="berita.php" class="btn btn-warning me-2">📰 Kelola Berita</a>
      <a href="logout.php" class="btn btn-danger">🚪 Logout</a>
    </div>

    <!-- Form Tambah Siswa -->
    <div class="card p-4 mb-4">
      <h5><?php echo $editData ? "✏️ Edit Siswa" : "➕ Tambah Siswa Baru"; ?></h5>
      <form method="post" class="row g-3">
      <input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">
      <div class="col-md-6">
        <input name="nama" placeholder="Nama Siswa" class="form-control" required
               value="<?php echo $editData['nama'] ?? ''; ?>">
      </div>
      <div class="col-md-6">
        <input name="jurusan" placeholder="Jurusan" class="form-control" required
               value="<?php echo $editData['jurusan'] ?? ''; ?>">
      </div>
      <div class="col-12 text-end">
        <?php if($editData){ ?>
          <button name="update" class="btn btn-warning">Update</button>
          <a href="siswa.php" class="btn btn-secondary">Batal</a>
        <?php } else { ?>
          <button name="tambah" class="btn btn-success">Tambah</button>
        <?php } ?>
      </div>
    </form>
    </div>

    <!-- Tabel Data Siswa -->
    <div class="card p-4">
    <h5>📋 Daftar Siswa</h5>
    <table class="table table-striped table-bordered">
      <tr class="text-center">
        <th>Nama</th><th>Jurusan</th><th>Aksi</th>
      </tr>
      <?php while($row = mysqli_fetch_assoc($data)){ ?>
      <tr>
        <td><?php echo $row['nama']; ?></td>
        <td><?php echo $row['jurusan']; ?></td>
        <td class="text-center">
          <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Hapus data ini?')" class="btn btn-danger btn-sm">Hapus</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>

  </div>
</body>
</html>
