<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Bulanan Surat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #111; }
        h2, p { margin: 0 0 6px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; font-size: 13px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
        .no-print { margin-bottom: 16px; text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print">
        <button onclick="window.print()">Cetak Halaman</button>
    </div>

    <h2>LAPORAN BULANAN SURAT</h2>
    <p>Periode: <strong><?= sprintf('%02d', $bulan) ?>/<?= (int) $tahun ?></strong> <?= !empty($jenis) ? '| Jenis: <strong>' . htmlspecialchars($jenis) . '</strong>' : '' ?></p>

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
                <tr><td colspan="8" style="text-align:center;">Tidak ada data surat.</td></tr>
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
</body>
</html>