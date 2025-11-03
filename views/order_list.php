<div class="container">
<h2>Orders <a class="btn-add" href="index.php?route=order&action=create_form">+ Add</a>
</h2>
<table class="table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Field</th>
        <th>Order Date</th>
        <th>Status</th>
        <th>Total</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach($orders as $o): ?>
        <tr>
            <td><?= $o['id'] ?></td>
            <td><?= htmlspecialchars($o['customer_name']) ?></td>
            <td><?= htmlspecialchars($o['field_name']) ?></td>
            <td><?= htmlspecialchars($o['order_date']) ?></td>
            <td><?= htmlspecialchars($o['status']) ?></td>
            <td><?= number_format($o['subtotal'] ?? 0,2) ?></td>
            <td>
                <a href="index.php?route=order&action=view&id=<?= $o['id'] ?>">View</a> |
                <form style="display:inline" action="index.php?route=order&action=status&id=<?= $o['id'] ?>" method="post">
                    <select name="status" onchange="this.form.submit()">
                        <option value="pending" <?= $o['status']=='pending'?'selected':'' ?>>pending</option>
                        <option value="confirmed" <?= $o['status']=='confirmed'?'selected':'' ?>>confirmed</option>
                        <option value="cancelled" <?= $o['status']=='cancelled'?'selected':'' ?>>cancelled</option>
                    </select>
                </form> |
                <a href="index.php?route=order&action=delete&id=<?= $o['id'] ?>" onclick="return confirm('Hapus order?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>