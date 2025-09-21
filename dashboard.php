<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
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
      border: none;
      background: none;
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

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
    }

    .menu-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 2rem;
      text-decoration: none;
      transition: all 0.2s ease;
      color: inherit;
    }

    .menu-card:hover {
      border-color: #cbd5e0;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
      transform: translateY(-2px);
      color: inherit;
      text-decoration: none;
    }

    .card-icon {
      width: 3rem;
      height: 3rem;
      background-color: #f7fafc;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      font-size: 1.25rem;
    }

    .card-title {
      font-size: 1.125rem;
      font-weight: 600;
      color: #1a202c;
      margin-bottom: 0.5rem;
    }

    .card-description {
      font-size: 0.875rem;
      color: #718096;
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

      .card-grid {
        grid-template-columns: 1fr;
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
        <p>Halo, <?= htmlspecialchars($_SESSION['user']) ?><?php if (isset($_SESSION['role'])): ?> (<?= ucfirst($_SESSION['role']) ?>)<?php endif; ?></p>
      </div>

      <nav>
        <div class="nav-item">
          <a href="dashboard.php" class="nav-link active">Dashboard</a>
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
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang di sistem pengadaan barang. Pilih menu untuk memulai.</p>
      </div>

      <div class="card-grid">
        <a href="customer.php" class="menu-card">
          <div class="card-icon">👥</div>
          <h3 class="card-title">Kelola Customer</h3>
          <p class="card-description">Tambah, edit, dan kelola data customer</p>
        </a>

        <a href="sales.php" class="menu-card">
          <div class="card-icon">📊</div>
          <h3 class="card-title">Kelola Sales</h3>
          <p class="card-description">Kelola data sales dan delivery order</p>
        </a>

        <a href="item.php" class="menu-card">
          <div class="card-icon">📦</div>
          <h3 class="card-title">Kelola Item</h3>
          <p class="card-description">Kelola data barang dan harga</p>
        </a>

        <a href="transaction.php" class="menu-card">
          <div class="card-icon">💼</div>
          <h3 class="card-title">Kelola Transaksi</h3>
          <p class="card-description">Catat dan kelola transaksi penjualan</p>
        </a>
      </div>
    </div>
  </div>

  <script src="bootstrap-5.3.7/js/bootstrap.bundle.min.js"></script>
</body>

</html>