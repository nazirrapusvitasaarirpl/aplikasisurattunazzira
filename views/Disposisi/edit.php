<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Disposisi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #222; }
        .container { max-width: 680px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 6px; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        textarea { min-height: 90px; }
        .btn { padding: 9px 15px; border: none; border-radius: 5px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #64748b; color: #fff; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 14px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Disposisi</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Surat</label>
            <select name="id_surat" required>
                <option value="">-- Pilih Surat --</option>
                <?php foreach ($suratList as $s): ?>
                    <option value="<?= $s['id_surat'] ?>" <?= (int) ($disposisi['id_surat'] ?? 0) === (int) $s['id_surat'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['nomor_surat']) ?> - <?= htmlspecialchars($s['perihal']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Pegawai TU</label>
            <select name="id_pegawai">
                <option value="">-- Pilih Pegawai TU --</option>
                <?php foreach ($pegawaiList as $p): ?>
                    <option value="<?= $p['id_pegawai'] ?>" <?= (int) ($disposisi['id_pegawai'] ?? 0) === (int) $p['id_pegawai'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nama_pegawai']) ?> (<?= htmlspecialchars($p['jabatan']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Disposisi</label>
            <input type="date" name="tanggal_disposisi" value="<?= htmlspecialchars($disposisi['tanggal_disposisi']) ?>" required>
        </div>

        <div class="form-group">
            <label>Isi Disposisi</label>
            <textarea name="isi_disposisi" required><?= htmlspecialchars($disposisi['isi_disposisi']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Status</label>
            <input type="text" name="status" value="<?= htmlspecialchars($disposisi['status']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php?page=disposisi" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>