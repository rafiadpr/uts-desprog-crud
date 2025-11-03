<?php
if (!empty($order) && !empty($order['id'])):
?>
<div class="container">
  <h2>Order #<?= $order['id'] ?></h2>
  <p>Customer: <?= htmlspecialchars($order['customer_name']) ?></p>
  <p>Order Date: <?= htmlspecialchars($order['order_date']) ?></p>
  <p>Status: <?= htmlspecialchars($order['status']) ?></p>
  <p>Total: <?= number_format($order['subtotal'] ?? 0,2) ?></p>

  <h3>Details</h3>
  <table class="table">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Jam Mulai</th>
          <th>Durasi (jam)</th>
          <th>Harga/jam</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($order['details'] as $d): ?>
          <tr>
              <td><?= htmlspecialchars($d['tanggal']) ?></td>
              <td><?= htmlspecialchars($d['jam_mulai']) ?></td>
              <td><?= htmlspecialchars($d['durasi_jam']) ?></td>
              <td><?= number_format($d['harga_per_jam'],2) ?></td>
              <td><?= number_format($d['subtotal'],2) ?></td>
          </tr>
      <?php endforeach; ?>
      </tbody>
  </table>
</div>
<?php else: ?>
<h2>Create Order</h2>
<form method="post" action="index.php?route=order&action=create" onsubmit="prepareDetails()">
    <label>Customer:
        <select name="customer_id" required>
            <option value="">-- pilih --</option>
            <?php
            $cm = new CustomerModel();
            foreach($cm->getAll() as $c) {
                echo "<option value=\"{$c['id']}\">".htmlspecialchars($c['nama'])."</option>";
            }
            ?>
        </select>
    </label><br>

    <label>Field:
        <select name="field_id" id="field_id" required>
            <option value="">-- pilih --</option>
            <?php
            $fm = new FieldModel();
            foreach($fm->getAll() as $f) {
                echo "<option value=\"{$f['id']}\" data-price=\"{$f['price_per_hour']}\">".htmlspecialchars($f['name'])." ({$f['type']})</option>";
            }
            ?>
        </select>
    </label><br>

    <label>Order Date:<br><input type="date" name="order_date" value="<?= date('Y-m-d') ?>"></label><br>

    <h4>Details (bisa lebih dari 1) </h4>
    <div id="details-area"></div>
    <button type="button" onclick="addDetail()">Tambah Detail</button><br><br>

    <!-- details_json akan diisi oleh JS -->
    <input type="hidden" name="details_json" id="details_json">
    <button type="submit">Buat Order</button>
</form>

<script>
function addDetail() {
    const idx = document.querySelectorAll('.detail-row').length;
    const html = `
    <div class="detail-row">
        <label>Tanggal: <input type="date" class="d-tanggal" required></label>
        <label>Jam Mulai: <input type="time" class="d-jam" required></label>
        <label>Durasi (jam): <input type="number" class="d-durasi" min="1" value="1" required></label>
        <label>Harga/jam: <input type="number" class="d-harga" step="0.01" required></label>
        <button type="button" onclick="this.parentElement.remove()">Hapus</button>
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
