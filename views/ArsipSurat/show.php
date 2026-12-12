<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Arsip Surat</title>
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
    <h2>Detail Arsip Surat</h2>
    <table>
        <tr><th>Nomor Surat</th><td><?= htmlspecialchars($arsip['nomor_surat'] ?? '-') ?></td></tr>
        <tr><th>Perihal Surat</th><td><?= htmlspecialchars($arsip['perihal'] ?? '-') ?></td></tr>
        <tr><th>Tanggal Arsip</th><td><?= htmlspecialchars($arsip['tanggal_arsip']) ?></td></tr>
        <tr><th>Lokasi Arsip</th><td><?= htmlspecialchars($arsip['lokasi_arsip']) ?></td></tr>
        <tr>
            <th>File Surat</th>
            <td>
                <?php if (!empty($arsip['file_surat'])): ?>
                    <a href="assets/images/surat/<?= htmlspecialchars($arsip['file_surat']) ?>" target="_blank">
                        <?= htmlspecialchars($arsip['file_surat']) ?>
                    </a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <a href="index.php?page=arsip" class="btn">Kembali</a>
</div>
</body>
</html>