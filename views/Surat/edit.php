<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Surat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #222; }
        .container { max-width: 680px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 6px; font-size: 14px; }
        input, select { width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; }
        .btn { padding: 9px 15px; border: none; border-radius: 5px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #64748b; color: #fff; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 14px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Surat</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Nomor Surat</label>
            <input type="text" name="nomor_surat" value="<?= htmlspecialchars($surat['nomor_surat']) ?>" required>
        </div>

        <div class="form-group">
            <label>Jenis Surat</label>
            <select name="jenis_surat" required>
                <option value="Masuk" <?= $surat['jenis_surat'] === 'Masuk' ? 'selected' : '' ?>>Masuk</option>
                <option value="Keluar" <?= $surat['jenis_surat'] === 'Keluar' ? 'selected' : '' ?>>Keluar</option>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Surat</label>
            <input type="date" name="tanggal_surat" value="<?= htmlspecialchars($surat['tanggal_surat']) ?>" required>
        </div>

        <div class="form-group">
            <label>Perihal</label>
            <input type="text" name="perihal" value="<?= htmlspecialchars($surat['perihal']) ?>" required>
        </div>

        <div class="form-group">
            <label>Asal Surat</label>
            <input type="text" name="asal_surat" value="<?= htmlspecialchars($surat['asal_surat'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Tujuan Surat</label>
            <select name="id_tujuan">
                <option value="">-- Pilih Tujuan Surat --</option>
                <?php foreach ($tujuanList as $t): ?>
                    <option value="<?= $t['id_tujuan'] ?>" <?= (int) ($surat['id_tujuan'] ?? 0) === (int) $t['id_tujuan'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($t['nama_tujuan']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Pegawai TU</label>
            <select name="id_pegawai">
                <option value="">-- Pilih Pegawai TU --</option>
                <?php foreach ($pegawaiList as $p): ?>
                    <option value="<?= $p['id_pegawai'] ?>" <?= (int) ($surat['id_pegawai'] ?? 0) === (int) $p['id_pegawai'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nama_pegawai']) ?> (<?= htmlspecialchars($p['jabatan']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php?page=surat" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>