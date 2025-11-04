<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary">Daftar Pesanan</h2>
    <a href="index.php?route=order&action=create_form" class="btn btn-success">
      + Tambah Pesanan
    </a>
  </div>

  <div class="table-responsive shadow-sm">
    <table class="table table-hover align-middle">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>Customer</th>
          <th>Lapangan</th>
          <th>Tanggal Pesan</th>
          <th>Status</th>
          <th>Total</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($orders as $o): ?>
        <tr>
          <td><?= $o['id'] ?></td>
          <td><?= htmlspecialchars($o['customer_name']) ?></td>
          <td><?= htmlspecialchars($o['field_name']) ?></td>
          <td><?= htmlspecialchars($o['order_date']) ?></td>
          <td>
            <?php
              $badge = [
                'pending' => 'warning',
                'confirmed' => 'success',
                'cancelled' => 'danger'
              ];
              $color = $badge[$o['status']] ?? 'secondary';
            ?>
            <span class="badge bg-<?= $color ?>"><?= htmlspecialchars($o['status']) ?></span>
          </td>
          <td>Rp <?= number_format($o['subtotal'] ?? 0, 2, ',', '.') ?></td>
          <td class="text-center">
            <a href="index.php?route=order&action=view&id=<?= $o['id'] ?>" class="btn btn-sm btn-info text-white">View</a>

            <form action="index.php?route=order&action=status&id=<?= $o['id'] ?>" method="post" class="d-inline">
              <select name="status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                <option value="pending" <?= $o['status']=='pending'?'selected':'' ?>>Pending</option>
                <option value="confirmed" <?= $o['status']=='confirmed'?'selected':'' ?>>Confirmed</option>
                <option value="cancelled" <?= $o['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
              </select>
            </form>

            <a href="index.php?route=order&action=delete&id=<?= $o['id'] ?>" 
               class="btn btn-sm btn-danger"
               onclick="return confirm('Hapus order ini?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
