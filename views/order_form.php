<?php if (!empty($order) && !empty($order['id'])): ?>
<div class="container my-5">
  <h2 class="fw-bold text-primary mb-3">Order #<?= $order['id'] ?></h2>

  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <p><strong>Customer:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
      <p><strong>Tanggal Pesan:</strong> <?= htmlspecialchars($order['order_date']) ?></p>
      <p><strong>Status:</strong> <span class="badge bg-info text-dark"><?= htmlspecialchars($order['status']) ?></span></p>
      <p><strong>Total:</strong> Rp <?= number_format($order['subtotal'] ?? 0, 2, ',', '.') ?></p>
    </div>
  </div>

  <h4 class="fw-semibold mb-3">Detail Pemesanan</h4>
  <div class="table-responsive shadow-sm">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th>Tanggal</th>
          <th>Jam Mulai</th>
          <th>Durasi (jam)</th>
          <th>Harga / jam</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($order['details'] as $d): ?>
        <tr>
          <td><?= htmlspecialchars($d['tanggal']) ?></td>
          <td><?= htmlspecialchars($d['jam_mulai']) ?></td>
          <td><?= htmlspecialchars($d['durasi_jam']) ?></td>
          <td>Rp <?= number_format($d['harga_per_jam'], 2, ',', '.') ?></td>
          <td>Rp <?= number_format($d['subtotal'], 2, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php else: ?>
<div class="container my-5">
  <h2 class="fw-bold text-primary mb-4">Buat Pesanan Baru</h2>

  <form method="post" action="index.php?route=order&action=create" onsubmit="prepareDetails()" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label class="form-label">Customer</label>
      <select name="customer_id" class="form-select" required>
        <option value="">-- pilih --</option>
        <?php
        $cm = new CustomerModel();
        foreach($cm->getAll() as $c) {
            echo "<option value=\"{$c['id']}\">".htmlspecialchars($c['nama'])."</option>";
        }
        ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Lapangan</label>
      <select name="field_id" id="field_id" class="form-select" required>
        <option value="">-- pilih --</option>
        <?php
        $fm = new FieldModel();
        foreach($fm->getAll() as $f) {
            echo "<option value=\"{$f['id']}\" data-price=\"{$f['price_per_hour']}\">"
               .htmlspecialchars($f['name'])." ({$f['type']})</option>";
        }
        ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Pesanan</label>
      <input type="date" name="order_date" class="form-control" value="<?= date('Y-m-d') ?>">
    </div>

    <h5 class="fw-semibold mb-3">Detail Waktu & Harga</h5>
    <div id="details-area" class="mb-3"></div>

    <button type="button" class="btn btn-outline-primary mb-3" onclick="addDetail()">+ Tambah Detail</button>

    <input type="hidden" name="details_json" id="details_json">

    <div class="d-grid">
      <button type="submit" class="btn btn-success btn-lg">Buat Pesanan</button>
    </div>
  </form>
</div>

<script>
function addDetail() {
  const html = `
  <div class="detail-row border rounded p-3 mb-3 bg-light">
    <div class="row g-2 align-items-center">
      <div class="col-md-3">
        <label class="form-label">Tanggal</label>
        <input type="date" class="form-control d-tanggal" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Jam Mulai</label>
        <input type="time" class="form-control d-jam" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Durasi (jam)</label>
        <input type="number" class="form-control d-durasi" min="1" value="1" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Harga/jam</label>
        <input type="number" class="form-control d-harga" step="0.01" required>
      </div>
      <div class="col-md-1 text-end">
        <button type="button" class="btn btn-sm btn-outline-danger mt-4" onclick="this.closest('.detail-row').remove()">🗑️</button>
      </div>
    </div>
  </div>`;
  document.getElementById('details-area').insertAdjacentHTML('beforeend', html);
}

function prepareDetails() {
  const rows = document.querySelectorAll('.detail-row');
  const details = [];
  const fieldId = document.getElementById('field_id').value;
  rows.forEach(r => {
    const tanggal = r.querySelector('.d-tanggal').value;
    const jam = r.querySelector('.d-jam').value;
    const durasi = parseInt(r.querySelector('.d-durasi').value);
    const harga = parseFloat(r.querySelector('.d-harga').value);
    if (tanggal && jam && durasi && harga) {
      details.push({
        field_id: fieldId,
        tanggal: tanggal,
        jam_mulai: jam,
        durasi_jam: durasi,
        harga_per_jam: harga
      });
    }
  });
  document.getElementById('details_json').value = JSON.stringify(details);
}
</script>
<?php endif; ?>
