<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: index.php");
  exit;
}
include 'koneksi.php';
$koneksi = new Koneksi();
$conn = $koneksi->connect();

// Tambah data
if (isset($_POST['tambah'])) {
  $nama = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $telp = $_POST['telp'];
  $fax = $_POST['fax'];
  $email = $_POST['email'];
  $conn->query("INSERT INTO customer (nama_customer, alamat, telp, fax, email) VALUES ('$nama', '$alamat', '$telp', '$fax', '$email')");
  header("Location: customer.php");
  exit;
}

// Hapus data
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  $conn->query("DELETE FROM customer WHERE id_customer=$id");
  header("Location: customer.php");
  exit;
}

// Edit data
$editMode = false;
$editData = [];

if (isset($_GET['edit'])) {
  $editMode = true;
  $id = $_GET['edit'];
  $result = $conn->query("SELECT * FROM customer WHERE id_customer=$id");
  $editData = $result->fetch_assoc();
}

if (isset($_POST['edit'])) {
  $id = $_POST['id_customer'];
  $nama = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $telp = $_POST['telp'];
  $fax = $_POST['fax'];
  $email = $_POST['email'];

  $conn->query("UPDATE customer SET 
        nama_customer='$nama', 
        alamat='$alamat', 
        telp='$telp', 
        fax='$fax', 
        email='$email' 
        WHERE id_customer=$id");
  header("Location: customer.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Kelola Customer</title>
  <link href="bootstrap-5.3.7/css/bootstrap.min.css" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background-color: #fafafa;
      color: #2d3748;
      line-height: 1.6;
    }

    .wrapper {
      display: flex;
      min-height: 100vh;
    }

    .sidebar {
      width: 260px;
      background-color: #ffffff;
      border-right: 1px solid #e2e8f0;
      padding: 2rem 0;
      position: fixed;
      height: 100vh;
      overflow-y: auto;
    }

    .sidebar-header {
      padding: 0 2rem 2rem;
      border-bottom: 1px solid #e2e8f0;
      margin-bottom: 2rem;
    }

    .sidebar-header h4 {
      font-size: 1.25rem;
      font-weight: 600;
      color: #1a202c;
      margin-bottom: 0.5rem;
    }

    .sidebar-header p {
      font-size: 0.875rem;
      color: #718096;
      margin: 0;
    }

    .nav-item {
      margin-bottom: 0.25rem;
    }

    .nav-link {
      display: flex;
      align-items: center;
      padding: 0.75rem 2rem;
      color: #4a5568;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.2s ease;
    }

    .nav-link:hover {
      background-color: #f7fafc;
      color: #2d3748;
    }

    .nav-link.active {
      background-color: #edf2f7;
      color: #2d3748;
      border-right: 3px solid #4299e1;
    }

    .nav-link.logout {
      color: #e53e3e;
    }

    .nav-link.logout:hover {
      background-color: #fed7d7;
      color: #c53030;
    }

    .content {
      flex: 1;
      margin-left: 260px;
      padding: 2rem;
    }

    .page-header {
      margin-bottom: 3rem;
    }

    .page-title {
      font-size: 2rem;
      font-weight: 700;
      color: #1a202c;
      margin-bottom: 0.5rem;
    }

    .page-subtitle {
      color: #718096;
      font-size: 1.125rem;
    }

    .form-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 2rem;
      margin-bottom: 2rem;
    }

    .form-title {
      font-size: 1.125rem;
      font-weight: 600;
      color: #1a202c;
      margin-bottom: 1.5rem;
    }

    .form-control {
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      transition: all 0.2s ease;
    }

    .form-control:focus {
      border-color: #4299e1;
      box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.1);
    }

    .btn {
      padding: 0.75rem 1.5rem;
      border-radius: 8px;
      font-weight: 500;
      font-size: 0.875rem;
      border: none;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .btn-primary {
      background-color: #4299e1;
      color: white;
    }

    .btn-primary:hover {
      background-color: #3182ce;
    }

    .btn-success {
      background-color: #48bb78;
      color: white;
    }

    .btn-success:hover {
      background-color: #38a169;
    }

    .btn-warning {
      background-color: #ed8936;
      color: white;
    }

    .btn-warning:hover {
      background-color: #dd6b20;
    }

    .btn-danger {
      background-color: #f56565;
      color: white;
    }

    .btn-danger:hover {
      background-color: #e53e3e;
    }

    .btn-sm {
      padding: 0.5rem 1rem;
      font-size: 0.75rem;
    }

    .table-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      overflow: hidden;
    }

    .table {
      margin: 0;
    }

    .table thead th {
      background-color: #f7fafc;
      border-bottom: 1px solid #e2e8f0;
      color: #4a5568;
      font-weight: 600;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 1rem;
    }

    .table tbody td {
      padding: 1rem;
      border-bottom: 1px solid #f1f5f9;
      font-size: 0.875rem;
    }

    .table tbody tr:last-child td {
      border-bottom: none;
    }

    .table tbody tr:hover {
      background-color: #f8fafc;
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
        z-index: 1000;
      }

      .content {
        margin-left: 0;
        padding: 1rem;
      }

      .page-title {
        font-size: 1.5rem;
      }

      .form-card {
        padding: 1.5rem;
      }
    }
  </style>
</head>

<body>
  <div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
      <div class="sidebar-header">
        <h4>Pengadaan Barang</h4>
        <p>Halo, <?= htmlspecialchars($_SESSION['user']) ?></p>
      </div>

      <nav>
        <div class="nav-item">
          <a href="dashboard.php" class="nav-link">Dashboard</a>
        </div>
        <div class="nav-item">
          <a href="customer.php" class="nav-link active">Kelola Customer</a>
        </div>
        <div class="nav-item">
          <a href="sales.php" class="nav-link">Kelola Sales</a>
        </div>
        <div class="nav-item">
          <a href="item.php" class="nav-link">Kelola Item</a>
        </div>
        <div class="nav-item">
          <a href="transaction.php" class="nav-link">Kelola Transaksi</a>
        </div>
        <div class="nav-item" style="margin-top: 2rem;">
          <a href="logout.php" class="nav-link logout">Logout</a>
        </div>
      </nav>
    </div>

    <!-- Content -->
    <div class="content">
      <div class="page-header">
        <h1 class="page-title">Kelola Customer</h1>
        <p class="page-subtitle">Tambah, edit, dan kelola data customer</p>
      </div>

      <!-- Form -->
      <div class="form-card">
        <h3 class="form-title"><?= $editMode ? 'Edit Customer' : 'Tambah Customer Baru' ?></h3>
        <form method="post">
          <?php if ($editMode): ?>
            <input type="hidden" name="id_customer" value="<?= $editData['id_customer'] ?>">
          <?php endif; ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Customer</label>
              <input type="text" name="nama" class="form-control" placeholder="Nama customer" value="<?= $editMode ? $editData['nama_customer'] : '' ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Telepon</label>
              <input type="text" name="telp" class="form-control" placeholder="Nomor telepon" value="<?= $editMode ? $editData['telp'] : '' ?>" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" placeholder="Alamat lengkap" rows="3" required><?= $editMode ? $editData['alamat'] : '' ?></textarea>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Fax</label>
              <input type="text" name="fax" class="form-control" placeholder="Nomor fax" value="<?= $editMode ? $editData['fax'] : '' ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="Alamat email" value="<?= $editMode ? $editData['email'] : '' ?>">
            </div>
          </div>
          <button type="submit" name="<?= $editMode ? 'edit' : 'tambah' ?>" class="btn btn-<?= $editMode ? 'primary' : 'success' ?>">
            <?= $editMode ? 'Update Customer' : 'Simpan Customer' ?>
          </button>
          <?php if ($editMode): ?>
            <a href="customer.php" class="btn btn-outline-secondary ms-2">Batal</a>
          <?php endif; ?>
        </form>
      </div>

      <!-- Table -->
      <div class="table-card">
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Fax</th>
                <th>Email</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $result = $conn->query("SELECT * FROM customer");
              while ($row = $result->fetch_assoc()):
              ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($row['nama_customer']) ?></td>
                  <td><?= htmlspecialchars($row['alamat']) ?></td>
                  <td><?= htmlspecialchars($row['telp']) ?></td>
                  <td><?= htmlspecialchars($row['fax']) ?></td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td>
                    <a href="?edit=<?= $row['id_customer'] ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                    <a href="?hapus=<?= $row['id_customer'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus customer ini?')">Hapus</a>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="bootstrap-5.3.7/js/bootstrap.bundle.min.js"></script>
</body>

</html>