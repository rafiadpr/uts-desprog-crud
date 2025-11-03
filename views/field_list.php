<div class="container">
<h2>Fields <a class="btn-add" href="index.php?route=field&action=edit">+ Add</a></h2>
<table class="table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Type</th>
        <th>Price/Hr</th>
        <th>Available</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach($fields as $f): ?>
        <tr>
            <td><?= $f['id'] ?></td>
            <td><?= htmlspecialchars($f['name']) ?></td>
            <td><?= htmlspecialchars($f['type']) ?></td>
            <td><?= number_format($f['price_per_hour'],2) ?></td>
            <td><?= $f['is_available'] ? 'Yes' : 'No' ?></td>
            <td>
                <a href="index.php?route=field&action=edit&id=<?= $f['id'] ?>">Edit</a> |
                <a href="index.php?route=field&action=delete&id=<?= $f['id'] ?>" onclick="return confirm('Hapus?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>