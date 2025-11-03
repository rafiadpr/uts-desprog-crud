<div class="container">
  <h1>🏟️ Dashboard Sistem Booking Lapangan</h1>
  <p>Selamat datang di sistem manajemen pemesanan lapangan. Berikut ringkasan data:</p>

  <div class="dashboard-cards">
    <div class="card">
      <h2><?= $totalFields ?? 0; ?></h2>
      <p>Total Lapangan</p>
    </div>

    <div class="card">
      <h2><?= $totalCustomers ?? 0; ?></h2>
      <p>Total Customer</p>
    </div>

    <div class="card">
      <h2><?= $totalOrders ?? 0; ?></h2>
      <p>Total Pesanan</p>
    </div>

    <div class="card">
      <h2>Rp <?= number_format($totalEarnings ?? 0, 0, ',', '.'); ?></h2>
      <p>Total Pendapatan</p>
    </div>
  </div>

  <div class="actions">
    <a href="index.php?route=field" class="btn">Kelola Lapangan</a>
    <a href="index.php?route=order" class="btn">Kelola Pesanan</a>
    <a href="index.php?route=order&action=create_form" class="btn">Buat Pesanan Baru</a>
  </div>
</div>
