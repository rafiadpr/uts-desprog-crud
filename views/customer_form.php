<?php
$editing = !empty($customer);
$id = $editing ? $customer['id'] : '';
$nama = $editing ? $customer['nama'] : '';
$telp = $editing ? $customer['telp'] : '';
$email = $editing ? $customer['email'] : '';
$actionUrl = $editing ? "index.php?route=customer&action=edit&id={$id}" : "index.php?route=customer&action=create";
?>
<div class="container">
<h2><?= $editing ? 'Edit' : 'Add' ?> Customer</h2>
<form method="post" action="<?= $actionUrl ?>">
    <label>Nama:<br><input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>" required></label><br>
    <label>Telp:<br><input type="text" name="telp" value="<?= htmlspecialchars($telp) ?>" required></label><br>
    <label>Email:<br><input type="email" name="email" value="<?= htmlspecialchars($email) ?>"></label><br>
    <button type="submit">Simpan</button>
</form>
</div>