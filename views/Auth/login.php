<?php include 'views/component/header.php'; ?>
<div class="container mt-5 col-md-4">
<div class="card p-4 shadow"><h3 class="text-center">Login</h3>
<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
<form method="POST"><input name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<button class="btn btn-primary w-100">Login</button></form>
<p class="mt-3 text-center">Belum punya akun? <a href="index.php?page=register&action=register">Register</a></p>
<p class="text-muted small text-center">admin@sekolah.com / password</p>
</div></div><?php include 'views/component/footerjs.php'; ?>