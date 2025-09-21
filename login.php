<?php
session_start();
include 'koneksi.php';

$koneksi = new Koneksi();
$conn = $koneksi->connect();

$error = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = "SELECT * FROM petugas WHERE username = '$username' AND password = '$password'";
  $result = $conn->query($query);

  if ($result && $result->num_rows > 0) {
    $data = $result->fetch_assoc();
    $_SESSION['login'] = true;
    $_SESSION['user'] = $data['username'];
    $_SESSION['level'] = $data['level'];
    $_SESSION['role'] = $data['level'];

    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Username atau Password salah!";
  }
}

// Jika sudah login, langsung alihkan
if (isset($_SESSION['login'])) {
  header("Location: dashboard.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Login - Aplikasi Pengadaan</title>
  <link rel="stylesheet" href="bootstrap-5.3.7/css/bootstrap.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background-color: #fafafa;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }

    .login-container {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      padding: 3rem;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .login-header {
      text-align: center;
      margin-bottom: 2rem;
    }

    .login-icon {
      width: 4rem;
      height: 4rem;
      background-color: #f7fafc;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1rem;
      font-size: 1.5rem;
      color: #4a5568;
    }

    .login-title {
      font-size: 1.875rem;
      font-weight: 700;
      color: #1a202c;
      margin-bottom: 0.5rem;
    }

    .login-subtitle {
      color: #718096;
      font-size: 0.875rem;
    }

    .form-label {
      font-weight: 500;
      color: #4a5568;
      margin-bottom: 0.5rem;
      display: block;
    }

    .form-control {
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 0.875rem 1rem;
      font-size: 0.875rem;
      width: 100%;
      transition: all 0.2s ease;
      margin-bottom: 1.5rem;
    }

    .form-control:focus {
      outline: none;
      border-color: #4299e1;
      box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.1);
    }

    .btn-login {
      background-color: #4299e1;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 0.875rem 1rem;
      font-size: 0.875rem;
      font-weight: 600;
      width: 100%;
      cursor: pointer;
      transition: all 0.2s ease;
      margin-bottom: 1.5rem;
    }

    .btn-login:hover {
      background-color: #3182ce;
    }

    .btn-login:active {
      transform: translateY(1px);
    }

    .alert {
      background-color: #fed7d7;
      color: #c53030;
      border: 1px solid #feb2b2;
      border-radius: 8px;
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      margin-bottom: 1.5rem;
    }

    .register-link {
      text-align: center;
      color: #718096;
      font-size: 0.875rem;
    }

    .register-link a {
      color: #4299e1;
      text-decoration: none;
      font-weight: 500;
    }

    .register-link a:hover {
      color: #3182ce;
      text-decoration: underline;
    }

    @media (max-width: 480px) {
      .login-container {
        padding: 2rem;
      }

      .login-title {
        font-size: 1.5rem;
      }
    }
  </style>
</head>

<body>
  <div class="login-container">
    <div class="login-header">
      <div class="login-icon">🔐</div>
      <h1 class="login-title">Masuk</h1>
      <p class="login-subtitle">Masuk ke aplikasi pengadaan barang</p>
    </div>

    <?php if ($error): ?>
      <div class="alert"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
      <div>
        <label class="form-label">Username</label>
        <input
          type="text"
          name="username"
          class="form-control"
          placeholder="Masukkan username Anda"
          required
          autocomplete="username">
      </div>

      <div>
        <label class="form-label">Password</label>
        <input
          type="password"
          name="password"
          class="form-control"
          placeholder="Masukkan password Anda"
          required
          autocomplete="current-password">
      </div>

      <button type="submit" class="btn-login">
        Masuk
      </button>
    </form>

    <div class="register-link">
      <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
    </div>
  </div>
</body>

</html>