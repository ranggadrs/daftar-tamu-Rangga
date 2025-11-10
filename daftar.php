<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun | Sistem Sumbangan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #6610f2, #0d6efd);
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
    .btn-success {
      border-radius: 10px;
      padding: 10px;
      background: #198754;
      border: none;
      font-weight: 500;
    }
    .btn-success:hover {
      background: #157347;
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
        <div class="alert alert-danger" role="alert">
          KALIAN TIDAK BISA DAFTAR HALAMAN INI, KARENA WEB INI BERSIFAT PRIVATE WKWKWK🙏🙏
       </div>
      <div class="card p-4 text-center">
        <div class="mb-3">
          <i class="bi bi-person-plus-fill fs-1"></i>
          <h3 class="mt-2 fw-bold">Daftar Akun</h3>
          <p class="text-light opacity-75">Buat akun baru untuk melanjutkan</p>
        </div>
        <form action="proses_register.php" method="POST">
          <div class="mb-3 text-start">
            <label for="nama" class="form-label text-light">Nama Lengkap</label>
            <input type="text" class="form-control" name="nama" placeholder="Masukkan nama lengkap" required>
          </div>
          <div class="mb-3 text-start">
            <label for="email" class="form-label text-light">Email</label>
            <input type="email" class="form-control" name="email" placeholder="Masukkan email" required>
          </div>
          <div class="mb-3 text-start">
            <label for="password" class="form-label text-light">Kata Sandi</label>
            <input type="password" class="form-control" name="password" placeholder="Masukkan kata sandi" required>
          </div>
          <button type="submit" class="btn btn-success w-100 mt-2">Daftar</button>
        </form>
        <div class="mt-3 text-light">
          Sudah punya akun? <a href="index.php">Masuk sekarang</a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>