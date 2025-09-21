<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: index.php");
  exit;
}
include 'koneksi.php';
$koneksi = new Koneksi();
$conn = $koneksi->connect();

// Tambah Petugas
if (isset($_POST['tambah'])) {
  $username = $_POST['username'];
  $password = $_POST['password']; // Bisa hash pakai password_hash()
  $conn->query("INSERT INTO petugas (username, password) VALUES ('$username', '$password')");
  header("Location: petugas.php");
  exit;
}

// Hapus Petugas
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  $conn->query("DELETE FROM petugas WHERE id_petugas=$id");
  header("Location: petugas.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Kelola Petugas</title>
  <link rel="stylesheet" href="bootstrap-5.3.7-dist/css/bootstrap.min.css">
  <style>
    .wrapper {
      display: flex;
      height: 100vh;
    }

    .sidebar {
      width: 250px;
      background: linear-gradient(135deg, #0d6efd, #0dcaf0);
      padding: 20px;
      color: white;
    }

    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 10px;
    }

    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }

    .content {
      flex: 1;
      padding: 40px;
      background-color: #f8f9fa;
      overflow-y: auto;
    }

    .card-form {
      background: white;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
    }

    .table thead {
      background-color: #0d6efd;
      color: white;
    }
  </style>
</head>

<body>

  <div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
      <h4>👨‍💼 PENGADAAN</h4>
      <p>Halo, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong></p>
      <hr>
      <a href="dashboard.php">🏠 Dashboard</a>
      <a href="customer.php">👥 Customer</a>
      <a href="sales.php">📄 Sales</a>
      <a href="item.php">📦 Item</a>
      <a href="transaction.php">💰 Transaksi</a>
      <a href="petugas.php">👨‍💼 Petugas</a>
      <a href="logout.php" class="text-danger" onclick="return confirm('Logout sekarang?')">🚪 Logout</a>
    </div>

    <!-- Konten -->
    <div class="content">
      <h3 class="mb-4">👨‍💼 Data Petugas</h3>

      <div class="card-form mb-4">
        <form method="post">
          <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" name="tambah" class="btn btn-primary">➕ Tambah Petugas</button>
        </form>
      </div>

      <!-- Tabel Petugas -->
      <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $result = $conn->query("SELECT * FROM petugas");
            while ($row = $result->fetch_assoc()):
            ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td>
                  <a href="?hapus=<?= $row['id_petugas'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus petugas ini?')">🗑 Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>