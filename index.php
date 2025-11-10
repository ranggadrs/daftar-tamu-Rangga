<?php
session_start();
include "data/koneksi.php";
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['login'])) {
    $username = $koneksi->real_escape_string($_POST['username']);
    $password = $_POST['password']; // pastikan password di database juga pakai md5

    $query = $koneksi->query("SELECT * FROM users WHERE username='$username' AND password='$password'");

    if ($query && $query->num_rows > 0) {
        $data = $query->fetch_assoc();

        // Simpan session dalam dua bentuk supaya kompatibel:
        $_SESSION['users'] = [
            'id' => $data['id'],
            'username' => $data['username'],
            'role' => $data['role']
        ];

        // Buat kunci session terpisah untuk kemudahan pengecekan
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        // Redirect sesuai role
        if ($data['role'] == 'admin') {
            header("Location: admin/index.php");
            exit;
        } else {
            header("Location: umum/index.php");
            exit;
        }
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Sistem Sumbangan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #0d6efd, #6610f2);
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      backdrop-filter: blur(12px);
      background-color: rgba(255, 255, 255, 0.15);
      border: 1px solid rgba(255, 255, 255, 0.3);
      color: #fff;
      border-radius: 20px;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
    }
    .form-control {
      border-radius: 10px;
      background-color: rgba(255,255,255,0.2);
      color: #fff;
      border: none;
    }
    .form-control::placeholder {
      color: #ddd;
    }
    .btn-primary {
      border-radius: 10px;
      padding: 10px;
      background: #0dcaf0;
      border: none;
      font-weight: 500;
    }
    .btn-primary:hover {
      background: #0bbbe0;
    }
    a {
      color: #0dcaf0;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card p-4 text-center">
        <div class="mb-3">
          <i class="bi bi-shield-lock-fill fs-1"></i>
          <h3 class="mt-2 fw-bold">Login</h3>
          <p class="text-light opacity-75">Masuk ke akun Anda</p>
        </div>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger py-2"><?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
          <div class="mb-3 text-start">
            <label for="username" class="form-label text-light">Username</label>
            <input type="text" class="form-control" name="username" placeholder="Masukkan username" required>
          </div>
          <div class="mb-3 text-start">
            <label for="password" class="form-label text-light">Kata Sandi</label>
            <input type="password" class="form-control" id="pass" name="password" placeholder="Masukkan kata sandi" required>
          </div>
          <label>
            <input id="cek" type="checkbox"> Tampilkan Password
          </label>
          <button type="submit" class="btn btn-primary w-100 mt-2" name="login">Masuk</button>
        </form>

        <div class="mt-3 text-light">
          Belum punya akun? <a href="daftar.php">Daftar sekarang</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const inputPassword = document.getElementById("pass");
  const showPassword = document.getElementById("cek");

  showPassword.addEventListener("input", (e) => {
    inputPassword.type = e.target.checked ? "text" : "password";
  });
</script>

</body>
</html>