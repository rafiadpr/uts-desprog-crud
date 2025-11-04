<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary">Daftar Lapangan</h2>
    <a href="index.php?route=field&action=edit" class="btn btn-success">+ Tambah Lapangan</a>
  </div>

  <div class="table-responsive shadow-sm">
    <table class="table table-hover align-middle">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Tipe</th>
          <th>Harga/Jam</th>
          <th>Ketersediaan</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($fields as $f): ?>
        <tr>
          <td><?= $f['id'] ?></td>
          <td><?= htmlspecialchars($f['name']) ?></td>
          <td><?= htmlspecialchars($f['type']) ?></td>
          <td>Rp <?= number_format($f['price_per_hour'], 2, ',', '.') ?></td>
          <td>
            <?php if ($f['is_available']): ?>
              <span class="badge bg-success">Tersedia</span>
            <?php else: ?>
              <span class="badge bg-danger">Tidak</span>
            <?php endif; ?>
          </td>
          <td class="text-center">
            <a href="index.php?route=field&action=edit&id=<?= $f['id'] ?>" class="btn btn-sm btn-warning text-white">Edit</a>
            <a href="index.php?route=field&action=delete&id=<?= $f['id'] ?>" 
               class="btn btn-sm btn-danger"
               onclick="return confirm('Hapus data lapangan ini?')">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
