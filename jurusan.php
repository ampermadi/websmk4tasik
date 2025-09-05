<?php include 'includes/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jurusan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <?php include 'navbar.php'; ?>

  <div class="container my-4">
    <h2>Jurusan</h2>
    <ul>
      <?php
      $result = mysqli_query($koneksi, "SELECT DISTINCT jurusan FROM siswa");
      while($row = mysqli_fetch_assoc($result)){
          echo "<li>" . htmlspecialchars($row['jurusan']) . "</li>";
      }
      ?>
    </ul>
  </div>
  <?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>