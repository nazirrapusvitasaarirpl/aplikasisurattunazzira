<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
            color: #222;
        }
        .topbar {
            background: #1e293b;
            color: #fff;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar a {
            color: #fca5a5;
            text-decoration: none;
            font-weight: bold;
        }
        .container {
            max-width: 1100px;
            margin: 24px auto;
            padding: 0 16px;
        }
        .welcome {
            background: #fff;
            padding: 18px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .card {
            background: #fff;
            padding: 18px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        .card .label {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 6px;
        }
        .card .value {
            font-size: 26px;
            font-weight: bold;
            color: #0f172a;
        }
        .panel {
            background: #fff;
            padding: 18px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 8px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background: #f8fafc;
        }
        .nav-links {
            margin-top: 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .nav-links a {
            display: inline-block;
            padding: 7px 12px;
            background: #e2e8f0;
            color: #0f172a;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
        }
        .nav-links a:hover {
            background: #cbd5e1;
        }
    </style>
</head>
<body>

<div class="topbar">
    <div><strong>Sistem Tata Usaha</strong></div>
    <div>
        <?= htmlspecialchars($userLogin['nama_user'] ?? $userLogin['username'] ?? 'User') ?>
        (<?= htmlspecialchars($userLogin['level'] ?? '-') ?>) |
        <a href="index.php?page=logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="welcome">
        <h2 style="margin: 0 0 6px;">Selamat Datang, <?= htmlspecialchars($userLogin['nama_user'] ?? 'Pengguna') ?>!</h2>
        <p style="margin: 0; color: #475569;">Level akun: <strong><?= htmlspecialchars($userLogin['level'] ?? '-') ?></strong></p>

        <div class="nav-links">
            <a href="index.php?page=surat">Surat</a>
            <a href="index.php?page=disposisi">Disposisi</a>
            <a href="index.php?page=arsip">Arsip Surat</a>
            <a href="index.php?page=pengajuan">Pengajuan Surat</a>
            <a href="index.php?page=tujuan">Tujuan Surat</a>
            <a href="index.php?page=pegawai">Pegawai TU</a>
            <?php if (($userLogin['level'] ?? '') === 'admin'): ?>
                <a href="index.php?page=user">Manajemen User</a>
            <?php endif; ?>
            <a href="index.php?page=laporan">Laporan</a>
        </div>
    </div>

    <div class="grid">
        <div class="card">
            <div class="label">Total Surat</div>
            <div class="value"><?= $stats['total_surat'] ?></div>
        </div>
        <div class="card">
            <div class="label">Surat Masuk / Keluar</div>
            <div class="value"><?= $stats['surat_masuk'] ?> / <?= $stats['surat_keluar'] ?></div>
        </div>
        <div class="card">
            <div class="label">Total Disposisi</div>
            <div class="value"><?= $stats['total_disposisi'] ?></div>
        </div>
        <div class="card">
            <div class="label">Arsip Surat</div>
            <div class="value"><?= $stats['total_arsip'] ?></div>
        </div>
        <div class="card">
            <div class="label">Pengajuan Menunggu</div>
            <div class="value"><?= $stats['pengajuan_menunggu'] ?></div>
        </div>
        <div class="card">
            <div class="label">Pegawai TU / User</div>
            <div class="value"><?= $stats['total_pegawai'] ?> / <?= $stats['total_user'] ?></div>
        </div>
    </div>

    <div class="panel">
        <h3 style="margin: 0;">Surat Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>No. Surat</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Perihal</th>
                    <th>Asal / Tujuan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($suratTerbaru)): ?>
                    <tr><td colspan="5">Belum ada data surat.</td></tr>
                <?php else: ?>
                    <?php foreach ($suratTerbaru as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['nomor_surat']) ?></td>
                            <td><?= htmlspecialchars($s['jenis_surat']) ?></td>
                            <td><?= htmlspecialchars($s['tanggal_surat']) ?></td>
                            <td><?= htmlspecialchars($s['perihal']) ?></td>
                            <td><?= htmlspecialchars($s['asal_surat'] ?: ($s['nama_tujuan'] ?? '-')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="panel">
        <h3 style="margin: 0;">Pengajuan Surat Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>Pemohon</th>
                    <th>Jenis Pengajuan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pengajuanTerbaru)): ?>
                    <tr><td colspan="4">Belum ada data pengajuan surat.</td></tr>
                <?php else: ?>
                    <?php foreach ($pengajuanTerbaru as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['nama_pemohon']) ?></td>
                            <td><?= htmlspecialchars($p['jenis_pengajuan']) ?></td>
                            <td><?= htmlspecialchars($p['tanggal_pengajuan']) ?></td>
                            <td><?= htmlspecialchars($p['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>