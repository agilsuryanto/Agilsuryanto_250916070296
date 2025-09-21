<?php
include 'koneksi.php';
$koneksi = new Koneksi();
$conn = $koneksi->connect();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);
  $confirm_password = trim($_POST['confirm_password']);

  // Validasi
  if (empty($username) || empty($password) || empty($confirm_password)) {
    $error = "Semua field harus diisi!";
  } elseif ($password !== $confirm_password) {
    $error = "Password dan konfirmasi password tidak cocok!";
  } elseif (strlen($password) < 6) {
    $error = "Password minimal 6 karakter!";
  } else {
    // Cek apakah username sudah ada
    $cek = $conn->query("SELECT * FROM petugas WHERE username = '$username'");
    if ($cek->num_rows > 0) {
      $error = "Username sudah digunakan!";
    } else {
      // Insert data (dalam production, gunakan password_hash untuk keamanan)
      $conn->query("INSERT INTO petugas (username, password) VALUES ('$username', '$password')");
      $success = "Registrasi berhasil! Anda akan dialihkan ke halaman login.";
      header("refresh:2; url=login.php");
    }
  }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Daftar - Aplikasi Pengadaan</title>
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

    .register-container {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      padding: 3rem;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .register-header {
      text-align: center;
      margin-bottom: 2rem;
    }

    .register-icon {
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

    .register-title {
      font-size: 1.875rem;
      font-weight: 700;
      color: #1a202c;
      margin-bottom: 0.5rem;
    }

    .register-subtitle {
      color: #718096;
      font-size: 0.875rem;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-label {
      font-weight: 500;
      color: #4a5568;
      margin-bottom: 0.5rem;
      display: block;
      font-size: 0.875rem;
    }

    .form-control {
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 0.875rem 1rem;
      font-size: 0.875rem;
      width: 100%;
      transition: all 0.2s ease;
    }

    .form-control:focus {
      outline: none;
      border-color: #4299e1;
      box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.1);
    }

    .form-control.is-invalid {
      border-color: #f56565;
    }

    .form-control.is-valid {
      border-color: #48bb78;
    }

    .password-strength {
      margin-top: 0.5rem;
      font-size: 0.75rem;
      color: #718096;
    }

    .strength-bar {
      height: 4px;
      background-color: #e2e8f0;
      border-radius: 2px;
      margin-top: 0.25rem;
      overflow: hidden;
    }

    .strength-fill {
      height: 100%;
      transition: all 0.3s ease;
      border-radius: 2px;
    }

    .strength-weak {
      background-color: #f56565;
      width: 33%;
    }

    .strength-medium {
      background-color: #ed8936;
      width: 66%;
    }

    .strength-strong {
      background-color: #48bb78;
      width: 100%;
    }

    .btn-register {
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

    .btn-register:hover:not(:disabled) {
      background-color: #3182ce;
    }

    .btn-register:disabled {
      background-color: #cbd5e0;
      color: #a0aec0;
      cursor: not-allowed;
    }

    .btn-register:active {
      transform: translateY(1px);
    }

    .alert {
      border-radius: 8px;
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      margin-bottom: 1.5rem;
      border: 1px solid;
    }

    .alert-success {
      background-color: #c6f6d5;
      color: #22543d;
      border-color: #9ae6b4;
    }

    .alert-danger {
      background-color: #fed7d7;
      color: #c53030;
      border-color: #feb2b2;
    }

    .login-link {
      text-align: center;
      color: #718096;
      font-size: 0.875rem;
    }

    .login-link a {
      color: #4299e1;
      text-decoration: none;
      font-weight: 500;
    }

    .login-link a:hover {
      color: #3182ce;
      text-decoration: underline;
    }

    .requirements {
      background-color: #f7fafc;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      padding: 0.75rem;
      margin-top: 0.5rem;
    }

    .requirements-title {
      font-size: 0.75rem;
      font-weight: 600;
      color: #4a5568;
      margin-bottom: 0.5rem;
    }

    .requirement-item {
      display: flex;
      align-items: center;
      font-size: 0.75rem;
      color: #718096;
      margin-bottom: 0.25rem;
    }

    .requirement-item:last-child {
      margin-bottom: 0;
    }

    .requirement-check {
      width: 1rem;
      height: 1rem;
      border-radius: 50%;
      background-color: #e2e8f0;
      margin-right: 0.5rem;
      transition: all 0.2s ease;
    }

    .requirement-check.valid {
      background-color: #48bb78;
      color: white;
    }

    @media (max-width: 480px) {
      .register-container {
        padding: 2rem;
      }

      .register-title {
        font-size: 1.5rem;
      }
    }
  </style>
</head>

<body>
  <div class="register-container">
    <div class="register-header">
      <div class="register-icon">👤</div>
      <h1 class="register-title">Daftar</h1>
      <p class="register-subtitle">Buat akun baru untuk aplikasi pengadaan barang</p>
    </div>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" id="registerForm">
      <div class="form-group">
        <label class="form-label">Username</label>
        <input
          type="text"
          name="username"
          id="username"
          class="form-control"
          placeholder="Masukkan username"
          value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
          required
          autocomplete="username">
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <input
          type="password"
          name="password"
          id="password"
          class="form-control"
          placeholder="Masukkan password"
          required
          autocomplete="new-password">
        <div class="password-strength">
          <div class="strength-bar">
            <div class="strength-fill" id="strengthFill"></div>
          </div>
          <div id="strengthText">Masukkan password minimal 6 karakter</div>
        </div>

        <div class="requirements">
          <div class="requirements-title">Persyaratan Password:</div>
          <div class="requirement-item">
            <div class="requirement-check" id="lengthCheck"></div>
            Minimal 6 karakter
          </div>
          <div class="requirement-item">
            <div class="requirement-check" id="letterCheck"></div>
            Mengandung huruf
          </div>
          <div class="requirement-item">
            <div class="requirement-check" id="numberCheck"></div>
            Mengandung angka (opsional)
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Konfirmasi Password</label>
        <input
          type="password"
          name="confirm_password"
          id="confirmPassword"
          class="form-control"
          placeholder="Konfirmasi password"
          required
          autocomplete="new-password">
        <div id="confirmMessage" style="font-size: 0.75rem; margin-top: 0.25rem;"></div>
      </div>

      <button type="submit" class="btn-register" id="submitBtn">
        Daftar
      </button>
    </form>

    <div class="login-link">
      <p>Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
    </div>
  </div>

  <script>
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');
    const strengthFill = document.getElementById('strengthFill');
    const strengthText = document.getElementById('strengthText');
    const submitBtn = document.getElementById('submitBtn');
    const lengthCheck = document.getElementById('lengthCheck');
    const letterCheck = document.getElementById('letterCheck');
    const numberCheck = document.getElementById('numberCheck');
    const confirmMessage = document.getElementById('confirmMessage');

    function checkPasswordStrength(pwd) {
      let score = 0;
      let feedback = [];

      // Length check
      if (pwd.length >= 6) {
        score += 1;
        lengthCheck.classList.add('valid');
        lengthCheck.innerHTML = '✓';
      } else {
        lengthCheck.classList.remove('valid');
        lengthCheck.innerHTML = '';
      }

      // Letter check
      if (/[a-zA-Z]/.test(pwd)) {
        score += 1;
        letterCheck.classList.add('valid');
        letterCheck.innerHTML = '✓';
      } else {
        letterCheck.classList.remove('valid');
        letterCheck.innerHTML = '';
      }

      // Number check (optional)
      if (/[0-9]/.test(pwd)) {
        score += 1;
        numberCheck.classList.add('valid');
        numberCheck.innerHTML = '✓';
      } else {
        numberCheck.classList.remove('valid');
        numberCheck.innerHTML = '';
      }

      // Update strength indicator
      strengthFill.className = 'strength-fill';
      if (score === 0) {
        strengthText.textContent = 'Masukkan password minimal 6 karakter';
        strengthFill.style.width = '0%';
      } else if (score === 1) {
        strengthText.textContent = 'Password lemah';
        strengthFill.classList.add('strength-weak');
      } else if (score === 2) {
        strengthText.textContent = 'Password sedang';
        strengthFill.classList.add('strength-medium');
      } else {
        strengthText.textContent = 'Password kuat';
        strengthFill.classList.add('strength-strong');
      }

      return score >= 2; // At least medium strength
    }

    function checkPasswordMatch() {
      const pwd = password.value;
      const confirmPwd = confirmPassword.value;

      if (confirmPwd.length === 0) {
        confirmPassword.classList.remove('is-valid', 'is-invalid');
        confirmMessage.textContent = '';
        return false;
      }

      if (pwd === confirmPwd) {
        confirmPassword.classList.remove('is-invalid');
        confirmPassword.classList.add('is-valid');
        confirmMessage.style.color = '#48bb78';
        confirmMessage.textContent = 'Password cocok';
        return true;
      } else {
        confirmPassword.classList.remove('is-valid');
        confirmPassword.classList.add('is-invalid');
        confirmMessage.style.color = '#f56565';
        confirmMessage.textContent = 'Password tidak cocok';
        return false;
      }
    }

    function updateSubmitButton() {
      const isPasswordStrong = checkPasswordStrength(password.value);
      const isPasswordMatch = checkPasswordMatch();
      const isUsernameValid = document.getElementById('username').value.length >= 3;

      if (isPasswordStrong && isPasswordMatch && isUsernameValid) {
        submitBtn.disabled = false;
      } else {
        submitBtn.disabled = true;
      }
    }

    password.addEventListener('input', updateSubmitButton);
    confirmPassword.addEventListener('input', updateSubmitButton);
    document.getElementById('username').addEventListener('input', updateSubmitButton);

    // Initial state
    updateSubmitButton();
  </script>
</body>

</html>