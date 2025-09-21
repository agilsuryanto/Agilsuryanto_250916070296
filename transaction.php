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
  $id_edit = $_GET['edit'];
  $result = $conn->query("SELECT * FROM transaction WHERE id_transaction = $id_edit");
  $editData = $result->fetch_assoc();
}

if (isset($_POST['tambah'])) {
  $id_item = $_POST['id_item'];
  $qty = $_POST['quantity'];
  $price = $_POST['price'];
  $amount = $qty * $price;
  $conn->query("INSERT INTO transaction (id_item, quantity, price, amount) VALUES ('$id_item', '$qty', '$price', '$amount')");
  header("Location: transaction.php");
  exit;
}

if (isset($_POST['edit'])) {
  $id = $_POST['id_transaction'];
  $id_item = $_POST['id_item'];
  $qty = $_POST['quantity'];
  $price = $_POST['price'];
  $amount = $qty * $price;
  $conn->query("UPDATE transaction SET id_item='$id_item', quantity='$qty', price='$price', amount='$amount' WHERE id_transaction=$id");
  header("Location: transaction.php");
  exit;
}

if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  $conn->query("DELETE FROM transaction WHERE id_transaction=$id");
  header("Location: transaction.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Kelola Transaksi</title>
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

    .stats-row {
      background: #f7fafc;
      padding: 1rem;
      border-top: 1px solid #e2e8f0;
    }

    .stats-item {
      text-align: center;
    }

    .stats-value {
      font-size: 1.5rem;
      font-weight: 700;
      color: #1a202c;
    }

    .stats-label {
      font-size: 0.75rem;
      color: #718096;
      text-transform: uppercase;
      letter-spacing: 0.05em;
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

    .price-text {
      font-weight: 600;
      color: #2d3748;
    }

    .total-text {
      font-weight: 700;
      color: #48bb78;
    }

    .auto-calculate {
      background-color: #f7fafc;
      border: 1px dashed #cbd5e0;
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

      .stats-row {
        flex-direction: column;
        gap: 1rem;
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
          <a href="sales.php" class="nav-link">Kelola Sales</a>
        </div>
        <div class="nav-item">
          <a href="item.php" class="nav-link">Kelola Item</a>
        </div>
        <div class="nav-item">
          <a href="transaction.php" class="nav-link active">Kelola Transaksi</a>
        </div>
        <div class="nav-item" style="margin-top: 2rem;">
          <a href="logout.php" class="nav-link logout">Logout</a>
        </div>
      </nav>
    </div>

    <!-- Content -->
    <div class="content">
      <div class="page-header">
        <h1 class="page-title">Kelola Transaksi</h1>
        <p class="page-subtitle">Catat dan kelola transaksi penjualan barang</p>
      </div>

      <!-- Form -->
      <div class="form-card">
        <h3 class="form-title"><?= $editMode ? 'Edit Transaksi' : 'Tambah Transaksi Baru' ?></h3>
        <form method="post" id="transactionForm">
          <?php if ($editMode): ?>
            <input type="hidden" name="id_transaction" value="<?= $editData['id_transaction'] ?>">
          <?php endif; ?>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Pilih Barang</label>
              <select name="id_item" id="itemSelect" class="form-control" required>
                <option value="">-- Pilih Barang --</option>
                <?php
                $item = $conn->query("SELECT * FROM item ORDER BY nama_item");
                while ($i = $item->fetch_assoc()):
                  $id = $i['id_item'];
                  $nama = $i['nama_item'];
                  $harga = $i['harga_jual'];
                  $selected = ($editMode && $editData['id_item'] == $id) ? 'selected' : '';
                  echo "<option value='$id' data-price='$harga' $selected>$nama (Rp " . number_format($harga, 0, ',', '.') . ")</option>";
                endwhile;
                ?>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Jumlah</label>
              <input type="number" name="quantity" id="quantityInput" class="form-control" min="1" value="<?= $editMode ? $editData['quantity'] : '1' ?>" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Harga Satuan</label>
              <input type="number" step="0.01" name="price" id="priceInput" class="form-control" placeholder="0" value="<?= $editMode ? $editData['price'] : '' ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Total Harga</label>
              <input type="text" id="totalDisplay" class="form-control auto-calculate" placeholder="Rp 0" readonly>
            </div>
          </div>

          <button type="submit" name="<?= $editMode ? 'edit' : 'tambah' ?>" class="btn btn-<?= $editMode ? 'primary' : 'success' ?>">
            <?= $editMode ? 'Update Transaksi' : 'Simpan Transaksi' ?>
          </button>
          <?php if ($editMode): ?>
            <a href="transaction.php" class="btn btn-outline-secondary ms-2">Batal</a>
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
                <th>Barang</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Total</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $totalAmount = 0;
              $totalItems = 0;
              $sql = "SELECT transaction.*, item.nama_item, item.uom FROM transaction 
                   JOIN item ON transaction.id_item = item.id_item 
                   ORDER BY transaction.id_transaction DESC";
              $result = $conn->query($sql);
              if ($result && $result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
                  $totalAmount += $row['amount'];
                  $totalItems += $row['quantity'];
              ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td>
                      <div><?= htmlspecialchars($row['nama_item']) ?></div>
                      <?php if ($row['uom']): ?>
                        <small class="text-muted"><?= htmlspecialchars($row['uom']) ?></small>
                      <?php endif; ?>
                    </td>
                    <td><?= number_format($row['quantity'], 0, ',', '.') ?></td>
                    <td class="price-text">Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                    <td class="total-text">Rp <?= number_format($row['amount'], 0, ',', '.') ?></td>
                    <td>
                      <a href="?edit=<?= $row['id_transaction'] ?>" class="btn btn-warning btn-sm me-1">Edit</a>
                      <a href="?hapus=<?= $row['id_transaction'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</a>
                    </td>
                  </tr>
                <?php
                endwhile;
              else:
                ?>
                <tr>
                  <td colspan="6" class="text-center">Belum ada data transaksi</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <?php if ($result && $result->num_rows > 0): ?>
          <div class="stats-row">
            <div class="row">
              <div class="col-md-4 stats-item">
                <div class="stats-value"><?= $result->num_rows ?></div>
                <div class="stats-label">Total Transaksi</div>
              </div>
              <div class="col-md-4 stats-item">
                <div class="stats-value"><?= number_format($totalItems, 0, ',', '.') ?></div>
                <div class="stats-label">Total Item</div>
              </div>
              <div class="col-md-4 stats-item">
                <div class="stats-value">Rp <?= number_format($totalAmount, 0, ',', '.') ?></div>
                <div class="stats-label">Total Nilai</div>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <script src="bootstrap-5.3.7/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const itemSelect = document.getElementById('itemSelect');
      const priceInput = document.getElementById('priceInput');
      const quantityInput = document.getElementById('quantityInput');
      const totalDisplay = document.getElementById('totalDisplay');

      // Auto-fill price when item is selected
      itemSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const price = selectedOption.dataset.price;
        if (price) {
          priceInput.value = price;
          calculateTotal();
        }
      });

      // Calculate total when quantity or price changes
      [quantityInput, priceInput].forEach(input => {
        input.addEventListener('input', calculateTotal);
      });

      function calculateTotal() {
        const quantity = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;
        const total = quantity * price;

        totalDisplay.value = total > 0 ? 'Rp ' + total.toLocaleString('id-ID') : 'Rp 0';
      }

      // Initial calculation if editing
      calculateTotal();
    });
  </script>
</body>

</html>