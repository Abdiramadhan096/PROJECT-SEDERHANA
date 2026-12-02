<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>

<nav class="navbar">
    <a href="<?= site_url('buku') ?>" class="brand">📚 Perpustakaan</a>
    <span class="nav-info">Tambah Data Buku</span>
</nav>

<main class="container">
    <section class="card form-card">

        <a href="<?= site_url('buku') ?>" class="back-link">
            ← Kembali ke Daftar Buku
        </a>

        <h1>Tambah Buku Baru</h1>
        <p class="subtitle">Lengkapi informasi buku yang ingin disimpan.</p>

        <?php $errors = session()->getFlashdata('errors') ?? []; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('buku/simpan') ?>"
              method="post" style="margin-top:28px">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul"
                       value="<?= esc(old('judul') ?? '') ?>"
                       placeholder="Masukkan judul buku" required>
            </div>

            <div class="form-group">
                <label for="penulis">Nama Penulis</label>
                <input type="text" id="penulis" name="penulis"
                       value="<?= esc(old('penulis') ?? '') ?>"
                       placeholder="Masukkan nama penulis" required>
            </div>

            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="number" id="tahun_terbit"
                       name="tahun_terbit"
                       value="<?= esc(old('tahun_terbit') ?? '') ?>"
                       placeholder="Contoh: 2020"
                       min="1000" max="9999" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan Buku
                </button>
                <a href="<?= site_url('buku') ?>"
                   class="btn btn-secondary">Batal</a>
            </div>
        </form>

    </section>
</main>

</body>
</html>