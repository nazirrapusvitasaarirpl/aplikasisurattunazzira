<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengajuan Surat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #222; }
        .topbar { background: #1e293b; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #e2e8f0; text-decoration: none; margin-left: 12px; }
        .container { max-width: 1100px; margin: 24px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .btn { display: inline-block; padding: 7px 12px; border-radius: 5px; text-decoration: none; font-size: 13px; background: #2563eb; color: #fff; }
        .btn-sm { padding: 5px 9px; font-size: 12px; }
        .btn-warn { background: #d97706; }
        .btn-danger { background: #dc2626; }
        .btn-info { background: #0284c7; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 10px 8px; text-align: left; font-size: 14px; }
        th { background: #f8fafc; }
    </style>
</head>
<body>
<div class="topbar">
    <div><strong>Data Pengajuan Surat</strong></div>
    <div>
        <a href="index.php?page=dashboard">Dashboard</a>
        <a href="index.php?page=surat">Surat</a>
        <a href="index.php?page=logout">Logout</a>
    </div>
</div>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2 style="margin:0;">Daftar Pengajuan Surat</h2>
        <a href="index.php?page=pengajuan&action=create" class="btn">+ Tambah Pengajuan</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pemohon</th>
                <th>Jenis Pengajuan</th>
                <th>Tanggal Pengajuan</th>
                <th>Keterangan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($dataPengajuan)): ?>
                <tr><td colspan="7">Belum ada data pengajuan surat.</td></tr>
            <?php else: ?>
                <?php foreach ($dataPengajuan as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($row['nama_pemohon']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_pengajuan']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal_pengajuan']) ?></td>
                        <td><?= htmlspecialchars($row['keterangan'] ?: '-') ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td>
                            <a href="index.php?page=pengajuan&action=show&id=<?= $row['id_pengajuan'] ?>" class="btn btn-sm btn-info">Detail</a>
                            <a href="index.php?page=pengajuan&action=edit&id=<?= $row['id_pengajuan'] ?>" class="btn btn-sm btn-warn">Edit</a>
                            <a href="index.php?page=pengajuan&action=delete&id=<?= $row['id_pengajuan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pengajuan surat ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>