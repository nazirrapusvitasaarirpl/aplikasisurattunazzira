<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengajuan Surat</title>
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
    <h2>Edit Pengajuan Surat</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Nama Pemohon</label>
            <input type="text" name="nama_pemohon" value="<?= htmlspecialchars($pengajuan['nama_pemohon']) ?>" required>
        </div>

        <div class="form-group">
            <label>Jenis Pengajuan</label>
            <input type="text" name="jenis_pengajuan" value="<?= htmlspecialchars($pengajuan['jenis_pengajuan']) ?>" required>
        </div>

        <div class="form-group">
            <label>Tanggal Pengajuan</label>
            <input type="date" name="tanggal_pengajuan" value="<?= htmlspecialchars($pengajuan['tanggal_pengajuan']) ?>" required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan"><?= htmlspecialchars($pengajuan['keterangan'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" required>
                <?php foreach (['Menunggu', 'Diproses', 'Selesai', 'Ditolak'] as $st): ?>
                    <option value="<?= $st ?>" <?= ($pengajuan['status'] ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php?page=pengajuan" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>