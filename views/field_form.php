<?php
$editing = !empty($field);
$id = $editing ? $field['id'] : '';
$name = $editing ? $field['name'] : '';
$type = $editing ? $field['type'] : '';
$price = $editing ? $field['price_per_hour'] : '';
$location = $editing ? $field['location'] : '';
$is_available = $editing ? $field['is_available'] : 1;
$size = $editing ? ($field['size'] ?? '') : '';
$surface = $editing ? ($field['surface'] ?? '') : '';
$facilities = $editing ? ($field['facilities'] ?? '') : '';
$image_url = $editing ? ($field['image_url'] ?? '') : '';
$actionUrl = $editing ? "index.php?route=field&action=edit&id={$id}" : "index.php?route=field&action=create";
?>

<div class="container my-5">
  <h2 class="fw-bold text-primary mb-4"><?= $editing ? '✏️ Edit Lapangan' : '➕ Tambah Lapangan' ?></h2>

  <form method="post" action="<?= $actionUrl ?>" class="card shadow-sm p-4">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nama Lapangan</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Tipe</label>
        <input type="text" name="type" class="form-control" value="<?= htmlspecialchars($type) ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Harga per Jam</label>
        <input type="number" name="price_per_hour" class="form-control" step="0.01" value="<?= htmlspecialchars($price) ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Lokasi</label>
        <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($location) ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label">Ketersediaan</label>
        <select name="is_available" class="form-select">
          <option value="1" <?= $is_available ? 'selected' : '' ?>>Tersedia</option>
          <option value="0" <?= !$is_available ? 'selected' : '' ?>>Tidak</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Ukuran (Opsional)</label>
        <input type="text" name="size" class="form-control" value="<?= htmlspecialchars($size) ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label">Permukaan (Opsional)</label>
        <input type="text" name="surface" class="form-control" value="<?= htmlspecialchars($surface) ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label">Gambar (URL)</label>
        <input type="url" name="image_url" class="form-control" value="<?= htmlspecialchars($image_url) ?>">
      </div>

      <div class="col-12">
        <label class="form-label">Fasilitas</label>
        <textarea name="facilities" class="form-control" rows="3"><?= htmlspecialchars($facilities) ?></textarea>
      </div>
    </div>

    <div class="text-center mt-4">
      <button type="submit" class="btn btn-success btn-lg px-4">
        Simpan
      </button>
      <a href="index.php?route=field" class="btn btn-secondary btn-lg px-4 ms-2">Batal</a>
    </div>
  </form>
</div>
