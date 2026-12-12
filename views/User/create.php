<?php include 'views/component/header.php'; include 'views/component/user/navbar.php'; include 'views/component/user/sidebar.php'; ?>
<h3>Tambah User</h3><form method="POST" enctype="multipart/form-data">
<input name="nama" class="form-control mb-2" placeholder="Nama" required>
<input name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<select name="role" class="form-control mb-2"><option value="user">User</option><option value="pegawai">Pegawai</option><option value="admin">Admin</option></select>
<input type="file" name="foto" class="form-control mb-2"><button class="btn btn-success">Simpan</button></form>
<?php include 'views/component/user/footer.php'; ?>