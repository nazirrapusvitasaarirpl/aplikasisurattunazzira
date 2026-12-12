<?php
// Koneksi ke database
$koneksi = require __DIR__ . '/koneksi.php';

// Data akun yang akan dibuat
$nama_user = 'Nazzira User';
$username  = 'nazzirauser';
$password  = 'nazzirauser';
$level     = 'pegawai'; // pilihan pada enum: 'admin' atau 'pegawai'

// Periksa apakah username sudah digunakan
$stmt = $koneksi->prepare(
    "SELECT id_user FROM user WHERE username = ?"
);

$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<h3>Username sudah terdaftar!</h3>";
    echo "<p>Akun " . htmlspecialchars($username) . " tidak dibuat ulang.</p>";
    exit;
}

$stmt->close();

// Enkripsi password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Simpan akun ke database sesuai kolom tabel user
$stmt = $koneksi->prepare(
    "INSERT INTO user (username, password, nama_user, level) VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssss",
    $username,
    $passwordHash,
    $nama_user,
    $level
);

if ($stmt->execute()) {
    echo "<h2>Berhasil!</h2>";
    echo "<p>Akun pengguna berhasil dibuat.</p>";
    echo "<p>Username: <b>" . htmlspecialchars($username) . "</b></p>";
    echo "<p>Password: <b>" . htmlspecialchars($password) . "</b></p>";
    echo "<p>Level: <b>" . htmlspecialchars($level) . "</b></p>";
} else {
    echo "<h3>Gagal membuat akun!</h3>";
    echo "<p>" . htmlspecialchars($stmt->error) . "</p>";
}

$stmt->close();
$koneksi->close();
?>