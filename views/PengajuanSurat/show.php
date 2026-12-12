<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengajuan Surat</title>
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
    <h2>Detail Pengajuan Surat</h2>
    <table>
        <tr><th>Nama Pemohon</th><td><?= htmlspecialchars($pengajuan['nama_pemohon']) ?></td></tr>
        <tr><th>Jenis Pengajuan</th><td><?= htmlspecialchars($pengajuan['jenis_pengajuan']) ?></td></tr>
        <tr><th>Tanggal Pengajuan</th><td><?= htmlspecialchars($pengajuan['tanggal_pengajuan']) ?></td></tr>
        <tr><th>Keterangan</th><td><?= nl2br(htmlspecialchars($pengajuan['keterangan'] ?: '-')) ?></td></tr>
        <tr><th>Status</th><td><?= htmlspecialchars($pengajuan['status']) ?></td></tr>
    </table>
    <a href="index.php?page=pengajuan" class="btn">Kembali</a>
</div>
</body>
</html>