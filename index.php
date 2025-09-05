<?php include 'includes/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SMK N 4 Tasikmalaya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .stat-card {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }
    .stat-card:hover {
      transform: translateY(-5px);
    }
    .carousel-item img {
      height: 400px;
      object-fit: cover;
    }
    .section-title {
      margin: 40px 0 20px;
      text-align: center;
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<!-- Carousel -->
<div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="assets/img/hariguru.jpg" class="d-block w-100" alt="Hari Guru">
    </div>
    <div class="carousel-item">
      <img src="assets/img/smkn4.jpg" class="d-block w-100" alt="SMKN 4">
    </div>
    <div class="carousel-item">
      <img src="assets/img/tp1.jpg" class="d-block w-100" alt="Teknik">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Statistik -->
<div class="container my-5">
  <div class="row text-center">
    <div class="col-md-4 mb-3">
      <div  class="stat-card">
        <?php $guru = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) as jml FROM guru")); ?>
        <h3 class="text-primary"><?php echo $guru['jml']; ?></h3>
        <p class="fw-bold">Guru</p>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="stat-card">
        <?php $siswa = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) as jml FROM siswa")); ?>
        <h3 class="text-success"><?php echo $siswa['jml']; ?></h3>
        <p class="fw-bold">Siswa</p>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="stat-card">
        <?php $jurusan = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(DISTINCT jurusan) as jml FROM siswa")); ?>
        <h3 class="text-danger"><?php echo $jurusan['jml']; ?></h3>
        <p class="fw-bold">Jurusan</p>
      </div>
    </div>
  </div>
</div>

<!-- Berita -->
<div class="container">
  <h3 class="section-title">Berita Sekolah</h3>
  <?php 
  $data = mysqli_query($koneksi,"SELECT * FROM berita ORDER BY id DESC LIMIT 5");
  while($row = mysqli_fetch_assoc($data)){ ?>
    <div class="card mb-3 shadow-sm">
      <div class="card-body">
        <h5 class="card-title text-primary"><?php echo $row['judul']; ?></h5>
        <p class="card-text"><?php echo nl2br(substr($row['isi'],0,200)); ?>...</p>
        <a href="#" class="btn btn-sm btn-outline-primary">Baca Selengkapnya</a>
      </div>
    </div>
  <?php } ?>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
