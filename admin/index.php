<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      transition: transform 0.2s;
    }
    .card:hover {
      transform: scale(1.05);
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <h2 class="mb-4 text-center">📊 Dashboard Admin</h2>
    <div class="row g-4">

      <!-- Kelola Guru -->
      <div class="col-md-4">
        <div class="card shadow border-0">
          <div class="card-body text-center">
            <h5 class="card-title">👨‍🏫 Kelola Guru</h5>
            <p class="card-text">Tambah, lihat, dan hapus data guru.</p>
            <a href="guru.php" class="btn btn-primary">Kelola Guru</a>
          </div>
        </div>
      </div>

      <!-- Kelola Siswa -->
      <div class="col-md-4">
        <div class="card shadow border-0">
          <div class="card-body text-center">
            <h5 class="card-title">👩‍🎓 Kelola Siswa</h5>
            <p class="card-text">Tambah, lihat, dan hapus data siswa.</p>
            <a href="siswa.php" class="btn btn-success">Kelola Siswa</a>
          </div>
        </div>
      </div>

      <!-- Kelola Berita -->
      <div class="col-md-4">
        <div class="card shadow border-0">
          <div class="card-body text-center">
            <h5 class="card-title">📰 Kelola Berita</h5>
            <p class="card-text">Kelola informasi dan berita terbaru.</p>
            <a href="berita.php" class="btn btn-warning">Kelola Berita</a>
          </div>
        </div>
      </div>

    </div>

    <!-- Logout -->
    <div class="text-center mt-5">
      <a href="logout.php" class="btn btn-danger px-4">🚪 Logout</a>
    </div>
  </div>
</body>
</html>
