<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Arsip Surat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #222; }
        .container { max-width: 680px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 6px; font-size: 14px; }
        input, select { width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        .btn { padding: 9px 15px; border: none; border-radius: 5px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #64748b; color: #fff; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 14px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Arsip Surat</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Surat</label>
            <select name="id_surat" required>
                <option value="">-- Pilih Surat --</option>
                <?php foreach ($suratList as $s): ?>
                    <option value="<?= $s['id_surat'] ?>">
                        <?= htmlspecialchars($s['nomor_surat']) ?> - <?= htmlspecialchars($s['perihal']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Arsip</label>
            <input type="date" name="tanggal_arsip" value="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="form-group">
            <label>Lokasi Arsip</label>
            <input type="text" name="lokasi_arsip" placeholder="Contoh: Lemari Arsip A - Rak 2" required>
        </div>

        <div class="form-group">
            <label>File Surat (PDF, DOC, DOCX, JPG, PNG)</label>
            <input type="file" name="file_surat" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php?page=arsip" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>