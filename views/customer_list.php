<div class="container">
    <h2>Customers <a class="btn-add" href="index.php?route=customer&action=edit">+ Add</a></h2>
    <?php if(!empty($_GET['msg'])): ?><div class="alert">Success</div><?php endif; ?>
    <table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Telp</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($customers as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['id']) ?></td>
            <td><?= htmlspecialchars($c['nama']) ?></td>
            <td><?= htmlspecialchars($c['telp']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td>
                <a href="index.php?route=customer&action=edit&id=<?= $c['id'] ?>">Edit</a> |
                <a href="index.php?route=customer&action=delete&id=<?= $c['id'] ?>" onclick="return confirm('Hapus?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>