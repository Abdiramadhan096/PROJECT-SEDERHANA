<?php
$errors = session()->getFlashdata('errors') ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($judul) ?></title>
    <link rel="stylesheet" href="<?= base_url('css/umkm.css') ?>">
</head>
<body>

<header class="navbar">
    <a href="<?= site_url('/') ?>" class="brand">
        <span class="brand-logo">U</span>
        <span>Manajemen UMKM</span>
    </a>

    <a href="<?= site_url('/') ?>" class="btn btn-cancel">
        Kembali
    </a>
</header>

<main class="form-container">

    <section class="form-heading">
        <span class="eyebrow">PERBARUI DATA</span>
        <h1>Edit Produk</h1>
        <p>Ubah informasi produk sesuai kondisi terbaru.</p>
    </section>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form
        action="<?= site_url(
            'penjualan/update/' . $produk['id_penjualan']
        ) ?>"
        method="post"
        class="form-card"
    >
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="nama_produk">Nama Produk</label>

            <input
                type="text"
                id="nama_produk"
                name="nama_produk"
                value="<?= esc(
                    old('nama_produk', $produk['nama_produk']),
                    'attr'
                ) ?>"
                maxlength="100"
                required
            >
        </div>

        <div class="form-group">
            <label for="kategori">Kategori Produk</label>

            <input
                type="text"
                id="kategori"
                name="kategori"
                value="<?= esc(
                    old('kategori', $produk['kategori']),
                    'attr'
                ) ?>"
                maxlength="50"
                required
            >
        </div>

        <div class="form-group">
            <label for="stok">Jumlah Stok</label>

            <input
                type="number"
                id="stok"
                name="stok"
                value="<?= esc(
                    old('stok', $produk['stok']),
                    'attr'
                ) ?>"
                min="0"
                step="1"
                required
            >
        </div>

        <div class="form-actions">
            <a href="<?= site_url('/') ?>" class="btn btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>

</main>

</body>
</html>