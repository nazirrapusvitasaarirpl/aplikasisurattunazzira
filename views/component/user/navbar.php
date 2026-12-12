<nav class="navbar navbar-dark bg-primary">
<a class="navbar-brand ms-3 fw-bold" href="index.php?page=dashboard">TATA USAHA</a>
<span class="text-white me-3"><?= $_SESSION['user']['nama'] ?? '' ?> (<?= $_SESSION['user']['role'] ?? '' ?>) | <a href="index.php?page=logout&action=logout" class="text-white">Logout</a></span>
</nav>