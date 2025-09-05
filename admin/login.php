<?php
session_start();
include '../includes/koneksi.php';
if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];
    $cek = mysqli_query($koneksi,"SELECT * FROM admin WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($cek)>0){
        $_SESSION['admin']=true;
        header("Location: index.php");
    } else {
        echo "<script>alert('Login gagal');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin - SMK N 4 Tasikmalaya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f0f2f5;
    }
    .login-card {
      max-width: 400px;
      margin: 80px auto;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .login-card h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #0d6efd;
    }
  </style>
</head>
<body>
  <div class="login-card bg-white">
    <h2>Login Admin</h2>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>