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
<div class="form-container">
  <h2><?= $editing ? 'Edit' : 'Add' ?> Field</h2>
  <form method="post" action="<?= $actionUrl ?>">
      <label>Name:<br><input name="name" value="<?= htmlspecialchars($name) ?>" required></label><br>
      <label>Type:<br><input name="type" value="<?= htmlspecialchars($type) ?>" required></label><br>
      <label>Price per hour:<br><input name="price_per_hour" type="number" step="0.01" value="<?= htmlspecialchars($price) ?>" required></label><br>
      <label>Location:<br><input name="location" value="<?= htmlspecialchars($location) ?>"></label><br>
      <label>Available:
          <select name="is_available">
              <option value="1" <?= $is_available ? 'selected' : '' ?>>Yes</option>
              <option value="0" <?= !$is_available ? 'selected' : '' ?>>No</option>
          </select>
      </label><br>
      <h4>Detail (optional)</h4>
      <label>Size:<br><input name="size" value="<?= htmlspecialchars($size) ?>"></label><br>
      <label>Surface:<br><input name="surface" value="<?= htmlspecialchars($surface) ?>"></label><br>
      <label>Facilities:<br><textarea name="facilities"><?= htmlspecialchars($facilities) ?></textarea></label><br>
      <label>Image URL:<br><input name="image_url" value="<?= htmlspecialchars($image_url) ?>"></label><br>
      <button type="submit">Simpan</button>
  </form>
</div>