  <main class="container my-5">
    <div class="text-center mb-4">
      <h1 class="fw-bold">🏟️ Dashboard Sistem Booking Lapangan</h1>
      <p class="text-muted">Selamat datang di sistem manajemen pemesanan lapangan. Berikut ringkasan data:</p>
    </div>

    <div class="row g-4 text-center">
      <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h2 class="fw-bold text-primary"><?= $totalFields ?? 0; ?></h2>
            <p class="mb-0 text-secondary">Total Lapangan</p>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h2 class="fw-bold text-primary"><?= $totalCustomers ?? 0; ?></h2>
            <p class="mb-0 text-secondary">Total Customer</p>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h2 class="fw-bold text-primary"><?= $totalOrders ?? 0; ?></h2>
            <p class="mb-0 text-secondary">Total Pesanan</p>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h2 class="fw-bold text-success">Rp <?= number_format($totalEarnings ?? 0, 0, ',', '.'); ?></h2>
            <p class="mb-0 text-secondary">Total Pendapatan</p>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <a href="index.php?route=field" class="btn btn-primary mx-2">Kelola Lapangan</a>
      <a href="index.php?route=order" class="btn btn-warning mx-2 text-white">Kelola Pesanan</a>
      <a href="index.php?route=order&action=create_form" class="btn btn-success mx-2">Buat Pesanan Baru</a>
    </div>
  </main>