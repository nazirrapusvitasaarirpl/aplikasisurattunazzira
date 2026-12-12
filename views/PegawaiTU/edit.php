<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pegawai TU</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #222; }
        .container { max-width: 680px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 6px; font-size: 14px; }
        input, textarea { width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        textarea { min-height: 85px; }
        .btn { padding: 9px 15px; border: none; border-radius: 5px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #64748b; color: #fff; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 14px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Pegawai TU</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>NIP</label>
            <input type="text" name="nip" value="<?= htmlspecialchars($pegawai['nip'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Nama Pegawai</label>
            <input type="text" name="nama_pegawai" value="<?= htmlspecialchars($pegawai['nama_pegawai']) ?>" required>
        </div>

        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" value="<?= htmlspecialchars($pegawai['jabatan']) ?>" required>
        </div>

        <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="nohp" value="<?= htmlspecialchars($pegawai['nohp'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat"><?= htmlspecialchars($pegawai['alamat'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php?page=pegawai" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>