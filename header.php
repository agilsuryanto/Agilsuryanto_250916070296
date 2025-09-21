<div class="sidebar">
  <h4>APLIKASI PENGADAAN BARANG</h4>
  <p>Halo, <?= $_SESSION['user'] ?>!</p>
  <hr>
  <a href="dashboard.php">Dashboard</a>
  <a href="customer.php">Kelola Customer</a>
  <a href="sales.php">Kelola Sales</a>
  <a href="item.php">Kelola Item</a>
  <a href="transaction.php">Kelola Transaksi</a>
  <a href="logout.php" class="text-danger" onclick="return confirm('Apakah Anda yakin ingin logout?')">Logout</a>
</div>
