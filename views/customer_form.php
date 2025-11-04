<?php
$editing = !empty($customer);
$id = $editing ? $customer['id'] : '';
$nama = $editing ? $customer['nama'] : '';
$telp = $editing ? $customer['telp'] : '';
$email = $editing ? $customer['email'] : '';
$actionUrl = $editing ? "index.php?route=customer&action=edit&id={$id}" : "index.php?route=customer&action=create";
?>
<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0"><?= $editing ? 'Edit Customer' : 'Add Customer' ?></h4>
    </div>
    <div class="card-body">
      <form method="post" action="<?= $actionUrl ?>">
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($nama) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Telp</label>
          <input type="text" name="telp" class="form-control" value="<?= htmlspecialchars($telp) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php?route=customer" class="btn btn-secondary">⬅ Kembali</a>
      </form>
    </div>
  </div>
</div>
