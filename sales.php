<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: index.php");
  exit;
}
include 'koneksi.php';
$koneksi = new Koneksi();
$conn = $koneksi->connect();

$editMode = false;
$editData = [];

if (isset($_GET['edit'])) {
  $editMode = true;
  $id = $_GET['edit'];
  $result = $conn->query("SELECT * FROM sales WHERE id_sales = $id");
  $editData = $result->fetch_assoc();
}

if (isset($_POST['tambah'])) {
  $tgl = $_POST['tgl'];
  $id_customer = $_POST['id_customer'];
  $do_number = $_POST['do_number'];
  $status = $_POST['status'];
  $conn->query("INSERT INTO sales (tgl_sales, id_customer, do_number, status) VALUES ('$tgl', '$id_customer', '$do_number', '$status')");
  header("Location: sales.php");
  exit;
}

if (isset($_POST['edit'])) {
  $id_sales = $_POST['id_sales'];
  $tgl = $_POST['tgl'];
  $id_customer = $_POST['id_customer'];
  $do_number = $_POST['do_number'];
  $status = $_POST['status'];
  $conn->query("UPDATE sales SET tgl_sales='$tgl', id_customer='$id_customer', do_number='$do_number', status='$status' WHERE id_sales=$id_sales");
  header("Location: sales.php");
  exit;
}

if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  $conn->query("DELETE FROM sales WHERE id_sales=$id");
  header("Location: sales.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Kelola Sales</title>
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
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      transition: all 0.2s ease;
      width: 100%;
    }

    .form-control:focus {
      border-color: #4299e1;
      box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.1);
      outline: none;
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

    .btn-outline-secondary {
      background-color: transparent;
      color: #4a5568;
      border: 1px solid #e2e8f0;
    }

    .btn-outline-secondary:hover {
      background-color: #f7fafc;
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
      vertical-align: middle;
    }

    .table tbody tr:last-child td {
      border-bottom: none;
    }

    .table tbody tr:hover {
      background-color: #f8fafc;
    }

    .status-badge {
      display: inline-block;
      padding: 0.25rem 0.75rem;
      border-radius: 6px;
      font-size: 0.75rem;
      font-weight: 500;
      background-color: #e2e8f0;
      color: #4a5568;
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
          <a href="customer.php" class="nav-link">Kelola Customer</a>
        </div>
        <div class="nav-item">
          <a href="sales.php" class="nav-link active">Kelola Sales</a>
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
        <h1 class="page-title">Kelola Sales</h1>
        <p class="page-subtitle">Kelola data sales dan delivery order</p>
      </div>

      <!-- Form -->
      <div class="form-card">
        <h3 class="form-title"><?= $editMode ? 'Edit Sales' : 'Tambah Sales Baru' ?></h3>
        <form method="post">
          <?php if ($editMode): ?>
            <input type="hidden" name="id_sales" value="<?= $editData['id_sales'] ?>">
          <?php endif; ?>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal</label>
              <input type="date" name="tgl" class="form-control" value="<?= $editMode ? $editData['tgl_sales'] : date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">DO Number</label>
              <input type="text" name="do_number" class="form-control" placeholder="Nomor delivery order" value="<?= $editMode ? $editData['do_number'] : '' ?>" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Customer</label>
              <select name="id_customer" class="form-control" required>
                <option value="">Pilih Customer</option>
                <?php
                $cust = $conn->query("SELECT * FROM customer ORDER BY nama_customer");
                while ($c = $cust->fetch_assoc()):
                  $id = $c['id_customer'];
                  $selected = ($editMode && $editData['id_customer'] == $id) ? 'selected' : '';
                  echo "<option value='$id' $selected>{$c['nama_customer']}</option>";
                endwhile;
                ?>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Status</label>
              <select name="status" class="form-control" required>
                <option value="">Pilih Status</option>
                <option value="Pending" <?= ($editMode && $editData['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                <option value="Proses" <?= ($editMode && $editData['status'] == 'Proses') ? 'selected' : '' ?>>Proses</option>
                <option value="Selesai" <?= ($editMode && $editData['status'] == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                <option value="Dibatalkan" <?= ($editMode && $editData['status'] == 'Dibatalkan') ? 'selected' : '' ?>>Dibatalkan</option>
              </select>
            </div>
          </div>

          <button type="submit" name="<?= $editMode ? 'edit' : 'tambah' ?>" class="btn btn-<?= $editMode ? 'primary' : 'success' ?>">
            <?= $editMode ? 'Update Sales' : 'Simpan Sales' ?>
          </button>
          <?php if ($editMode): ?>
            <a href="sales.php" class="btn btn-outline-secondary ms-2">Batal</a>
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
                <th>Tanggal</th>
                <th>Customer</th>
                <th>DO Number</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $sql = "SELECT sales.*, customer.nama_customer FROM sales 
                    JOIN customer ON sales.id_customer = customer.id_customer
                    ORDER BY sales.tgl_sales DESC";
              $result = $conn->query($sql);
              if ($result && $result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
              ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tgl_sales'])) ?></td>
                    <td><?= htmlspecialchars($row['nama_customer']) ?></td>
                    <td><?= htmlspecialchars($row['do_number']) ?></td>
                    <td>
                      <span class="status-badge"><?= htmlspecialchars($row['status']) ?></span>
                    </td>
                    <td>
                      <a href="?edit=<?= $row['id_sales'] ?>" class="btn btn-warning btn-sm me-1">Edit</a>
                      <a href="?hapus=<?= $row['id_sales'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data sales ini?')">Hapus</a>
                    </td>
                  </tr>
                <?php
                endwhile;
              else:
                ?>
                <tr>
                  <td colspan="6" class="text-center">Belum ada data sales</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="bootstrap-5.3.7/js/bootstrap.bundle.min.js"></script>
</body>

</html>