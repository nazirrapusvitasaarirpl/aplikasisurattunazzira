<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Disposisi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #222; }
        .container { max-width: 680px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        th, td { padding: 10px 8px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { width: 190px; color: #475569; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 5px; text-decoration: none; font-size: 14px; background: #64748b; color: #fff; }
    </style>
</head>
<body>
<div class="container">
    <h2>Detail Disposisi</h2>
    <table>
        <tr><th>Nomor Surat</th><td><?= htmlspecialchars($disposisi['nomor_surat'] ?? '-') ?></td></tr>
        <tr><th>Perihal Surat</th><td><?= htmlspecialchars($disposisi['perihal'] ?? '-') ?></td></tr>
        <tr><th>Pegawai TU</th><td><?= htmlspecialchars($disposisi['nama_pegawai'] ?? '-') ?></td></tr>
        <tr><th>Tanggal Disposisi</th><td><?= htmlspecialchars($disposisi['tanggal_disposisi']) ?></td></tr>
        <tr><th>Isi Disposisi</th><td><?= nl2br(htmlspecialchars($disposisi['isi_disposisi'])) ?></td></tr>
        <tr><th>Status</th><td><?= htmlspecialchars($disposisi['status']) ?></td></tr>
    </table>
    <a href="index.php?page=disposisi" class="btn">Kembali</a>
</div>
</body>
</html>