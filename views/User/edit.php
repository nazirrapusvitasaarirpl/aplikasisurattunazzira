<?php include 'views/component/header.php'; include 'views/component/user/navbar.php'; include 'views/component/user/sidebar.php'; ?>
<h3>Edit User</h3><form method="POST">
<input name="nama" value="<?= $row['nama'] ?>" class="form-control mb-2" required>
<input name="email" value="<?= $row['email'] ?>" class="form-control mb-2" required>
<select name="role" class="form-control mb-2"><option value="user" <?= $row['role']=='user'?'selected':'' ?>>User</option><option value="pegawai" <?= $row['role']=='pegawai'?'selected':'' ?>>Pegawai</option><option value="admin" <?= $row['role']=='admin'?'selected':'' ?>>Admin</option></select>
<button class="btn btn-success">Update</button></form><?php include 'views/component/user/footer.php'; ?>