<?php
session_start();
include '../includes/koneksi.php';
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit; }

//tambah data
if(isset($_POST['tambah'])){
  $judul = $_POST['judul'];
  $isi   = $_POST['isi'];
  mysqli_query($koneksi, "INSERT INTO berita (judul, isi) VALUES ('$judul', '$isi')");
}


//hapus data
if(isset($_GET['hapus'])){
  $id = $_GET['hapus'];
  mysqli_query($koneksi, "DELETE FROM berita WHERE id=$id");
}

// Ambil data untuk edit
$editData = null;
if(isset($_GET['edit'])){
  $id = $_GET['edit'];
  $editData = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM berita WHERE id=$id"));
}

// Update data
if(isset($_POST['update'])){
  $id    = $_POST['id'];
  $judul  = $_POST['judul'];
  $isi = $_POST['isi'];
  mysqli_query($koneksi, "UPDATE berita SET judul='$judul', isi='$isi' WHERE id=$id");
  header("Location: berita.php"); exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Berita</title>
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
      <h2>📰 Kelola Berita Sekolah</h2>
      <p class="text-muted">Tambah, lihat, dan hapus berita sekolah dengan mudah</p>
    </div>

    <!-- Navigasi -->
    <div class="mb-4 text-center">
      <a href="guru.php" class="btn btn-primary me-2">👨‍🏫 Kelola Guru</a>
      <a href="siswa.php" class="btn btn-success me-2">👩‍🎓 Kelola Siswa</a>
      <a href="berita.php" class="btn btn-warning me-2">📰 Kelola Berita</a>
      <a href="logout.php" class="btn btn-danger">🚪 Logout</a>
    </div>

    <!-- Form Tambah / Edit Berita -->
  <div class="card p-4 mb-4">
    <h5><?php echo $editData ? "✏️ Edit Berita" : "➕ Tambah Berita Baru"; ?></h5>
    <form method="post" class="row g-3">
      <input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">
      <div class="col-12">
        <input name="judul" placeholder="Judul Berita" class="form-control" required
               value="<?php echo $editData['judul'] ?? ''; ?>">
      </div>
      <div class="col-12">
        <textarea name="isi" placeholder="isi Berita" rows="4" class="form-control" required
               value="<?php echo $editData['isi'] ?? ''; ?>"></textarea>
      </div>
      <div class="col-12 text-end">
        <?php if($editData){ ?>
          <button name="update" class="btn btn-warning">Update</button>
          <a href="berita.php" class="btn btn-secondary">Batal</a>
        <?php } else { ?>
          <button name="tambah" class="btn btn-success">Tambah</button>
        <?php } ?>
      </div>
    </form>
  </div>

    <!-- Tabel Berita -->
    <div class="card p-4">
    <h5>📋 Daftar Berita</h5>
    <table class="table table-striped table-bordered">
      <tr class="text-center">
        <th>Judul</th><th>Isi</th><th>Aksi</th>
      </tr>
      <?php while($row = mysqli_fetch_assoc($data)){ ?>
      <tr>
        <td><?php echo $row['judul']; ?></td>
        <td><?php echo $row['isi']; ?></td>
        <td class="text-center">
          <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Hapus berita ini?')" class="btn btn-danger btn-sm">Hapus</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>

  </div>
</body>
</html>
