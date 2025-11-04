<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Customers</h2>
    <!-- <a href="index.php?route=customer&action=edit" class="btn btn-primary">+ Add</a> -->
    <a href="index.php?route=customer&action=edit" class="btn btn-success">+ Tambah Customer</a>
  </div>

  <?php if (!empty($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      ✅ Data berhasil disimpan!
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <div class="table-responsive shadow-sm rounded">
    <table class="table table-striped table-hover align-middle">
      <thead class="table-primary">
        <tr>
          <th scope="col">ID</th>
          <th scope="col">Nama</th>
          <th scope="col">Telp</th>
          <th scope="col">Email</th>
          <th scope="col" class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($customers as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['id']) ?></td>
            <td><?= htmlspecialchars($c['nama']) ?></td>
            <td><?= htmlspecialchars($c['telp']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td class="text-center">
              <a href="index.php?route=customer&action=edit&id=<?= $c['id'] ?>" class="btn btn-sm btn-warning me-1">Edit</a>
              <a href="index.php?route=customer&action=delete&id=<?= $c['id'] ?>" 
                 class="btn btn-sm btn-danger"
                 onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
