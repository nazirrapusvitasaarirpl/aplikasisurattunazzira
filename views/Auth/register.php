<?php include 'views/component/header.php'; ?>
<div class="container mt-5 col-md-4"><div class="card p-4 shadow"><h3 class="text-center">Register</h3>
<form method="POST"><input name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>
<input name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<select name="role" class="form-control mb-2"><option value="user">User</option><option value="pegawai">Pegawai</option><option value="admin">Admin</option></select>
<button class="btn btn-success w-100">Daftar</button></form>
<p class="mt-3 text-center"><a href="index.php?page=login&action=login">Sudah punya akun? Login</a></p>
</div></div><?php include 'views/component/footerjs.php'; ?>