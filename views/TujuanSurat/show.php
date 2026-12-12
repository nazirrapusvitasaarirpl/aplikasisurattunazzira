<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tujuan Surat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #222; }
        .container { max-width: 680px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        th, td { padding: 10px 8px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { width: 180px; color: #475569; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 5px; text-decoration: none; font-size: 14px; background: #64748b; color: #fff; }
    </style>
</head>
<body>
<div class="container">
    <h2>Detail Tujuan Surat</h2>
    <table>
        <tr><th>Nama Tujuan</th><td><?= htmlspecialchars($tujuan['nama_tujuan']) ?></td></tr>
        <tr><th>Alamat</th><td><?= nl2br(htmlspecialchars($tujuan['alamat'] ?: '-')) ?></td></tr>
        <tr><th>Keterangan</th><td><?= nl2br(htmlspecialchars($tujuan['keterangan'] ?: '-')) ?></td></tr>
    </table>
    <a href="index.php?page=tujuan" class="btn">Kembali</a>
</div>
</body>
</html>