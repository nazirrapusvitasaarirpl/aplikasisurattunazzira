<?php include 'views/component/header.php'; include 'views/component/landing/navbar.php'; ?>
<div class="container text-center mt-5">
<h1 class="fw-bold">Selamat Datang Di Aplikasi Nazzira</h1>
<p class="text-muted">Kelola Surat Masuk, Surat Keluar, Disposisi, Arsip & Pengajuan Surat secara digital.</p>
<a href="index.php?page=login&action=login" class="btn btn-primary">Login</a>
<a href="index.php?page=register&action=register" class="btn btn-success">Register</a>
<div class="row mt-5">
<div class="col-md-4"><div class="card p-3"><h4>📩 Surat</h4><p>Pencatatan surat masuk & keluar</p></div></div>
<div class="col-md-4"><div class="card p-3"><h4>📤 Disposisi</h4><p>Teruskan surat ke pegawai terkait</p></div></div>
<div class="col-md-4"><div class="card p-3"><h4>🗄️ Arsip</h4><p>Arsip surat aman & mudah dicari</p></div></div>
</div></div>
<?php include 'views/component/landing/footer.php'; ?>