<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Bulanan Surat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #222; }
        .topbar { background: #1e293b; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #e2e8f0; text-decoration: none; margin-left: 12px; }
        .container { max-width: 1100px; margin: 24px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .subnav { display: flex; gap: 10px; margin-bottom: 18px; flex-wrap: wrap; }
        .subnav a { padding: 7px 12px; background: #e2e8f0; color: #0f172a; text-decoration: none; border-radius: 5px; font-size: 13px; }
        .subnav a.active { background: #2563eb; color: #fff; }
        .filter-form { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 16px; }
        input, select { padding: 8px; border: 1px solid #cbd5e1; border-radius: 5px; }
        .btn { padding: 8px 14px; border: none; border-radius: 5px; text-decoration: none; cursor: pointer; font-size: 13px; background: #2563eb; color: #fff; display: inline-block; }
        .btn-print { background: #0f766e; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 10px 8px; text-align: left; font-size: 14px; }
        th { background: #f8fafc; }
    </style>
</head>
<body>
<div class="topbar">
    <div><strong>Laporan Tata Usaha</strong></div>
    <div>
        <a href="index.php?page=dashboard">Dashboard</a>
        <a href="index.php?page=surat">Surat</a>
        <a href="index.php?page=logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="subnav">
        <a href="index.php?page=laporan&action=laporanharian">Laporan Harian</a>
        <a href="index.php?page=laporan&action=laporanbulanan" class="active">Laporan Bulanan</a>
        <a href="index.php?page=laporan&action=laporantahunan">Laporan Tahunan</a>
    </div>

    <h2 style="margin: 0 0 14px;">Laporan Bulanan Surat (<?= sprintf('%02d', $bulan) ?>/<?= $tahun ?>)</h2>

    <form method="GET" class="filter-form">
        <input type="hidden" name="page" value="laporan">
        <input type="hidden" name="action" value="laporanbulanan">
        <select name="bulan">
            <?php for ($b = 1; $b <= 12; $b++): ?>
                <option value="<?= $b ?>" <?= (int) $bulan === $b ? 'selected' : '' ?>>Bulan <?= sprintf('%02d', $b) ?></option>
            <?php endfor; ?>
        </select>
        <input type="number" name="tahun" value="<?= (int) $tahun ?>" min="2000" max="2100">
        <select name="jenis">
            <option value="">Semua Jenis</option>
            <option value="Masuk" <?= ($jenis ?? '') === 'Masuk' ? 'selected' : '' ?>>Masuk</option>
            <option value="Keluar" <?= ($jenis ?? '') === 'Keluar' ? 'selected' : '' ?>>Keluar</option>
        </select>
        <button type="submit" class="btn">Tampilkan</button>
        <a href="index.php?page=laporan&action=cetaklaporanbulanan&bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>&jenis=<?= urlencode($jenis ?? '') ?>" target="_blank" class="btn btn-print">Cetak</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Surat</th>
                <th>Jenis</th>
                <th>Tanggal</th>
                <th>Perihal</th>
                <th>Asal Surat</th>
                <th>Tujuan</th>
                <th>Pegawai TU</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($dataLaporan)): ?>
                <tr><td colspan="8">Tidak ada data surat pada bulan ini.</td></tr>
            <?php else: ?>
                <?php foreach ($dataLaporan as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($row['nomor_surat']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_surat']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal_surat']) ?></td>
                        <td><?= htmlspecialchars($row['perihal']) ?></td>
                        <td><?= htmlspecialchars($row['asal_surat'] ?: '-') ?></td>
                        <td><?= htmlspecialchars($row['nama_tujuan'] ?: '-') ?></td>
                        <td><?= htmlspecialchars($row['nama_pegawai'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>