<?php include 'views/component/header.php'; include 'views/component/user/navbar.php'; include 'views/component/user/sidebar.php'; ?>
<h3>Data User</h3><a href="index.php?page=user&action=create" class="btn btn-primary mb-3">+ Tambah</a>
<table class="table table-bordered table-striped"><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
<?php foreach($data as $r): ?><tr><td><?= $r['id'] ?></td><td><?= $r['nama'] ?></td><td><?= $r['email'] ?></td><td><span class="badge bg-secondary"><?= $r['role'] ?></span></td>
<td><a href="index.php?page=user&action=show&id=<?= $r['id'] ?>" class="btn btn-sm btn-info">Lihat</a>
<a href="index.php?page=user&action=edit&id=<?= $r['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="index.php?page=user&action=delete&id=<?= $r['id'] ?>" onclick="return confirm('Yakin?')" class="btn btn-sm btn-danger">Hapus</a></td></tr><?php endforeach; ?></table>
<?php include 'views/component/user/footer.php'; ?>