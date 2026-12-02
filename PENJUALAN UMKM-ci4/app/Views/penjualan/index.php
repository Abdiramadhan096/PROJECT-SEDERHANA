<?php
$success = session()->getFlashdata('success');
$error = session()->getFlashdata('error');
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

    <a href="<?= site_url('penjualan/tambah') ?>"
       class="btn btn-primary">
        + Tambah Produk
    </a>
</header>

<main class="container">

    <section class="hero">
        <span class="eyebrow">SISTEM INFORMASI UMKM</span>
        <h1>Data Produk UMKM</h1>
        <p>Kelola produk dan pantau persediaan usaha dengan mudah.</p>
    </section>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= esc($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= esc($error) ?>
        </div>
    <?php endif; ?>

    <section class="summary">
        <div class="summary-card">
            <span class="summary-icon">P</span>
            <div>
                <p>Total Jenis Produk</p>
                <h2><?= count($produk) ?></h2>
            </div>
        </div>

        <div class="summary-card">
            <span class="summary-icon">S</span>
            <div>
                <p>Total Stok Produk</p>
                <h2>
                    <?php
                    $totalStok = 0;

                    foreach ($produk as $item) {
                        $totalStok += (int) $item['stok'];
                    }

                    echo $totalStok;
                    ?>
                </h2>
            </div>
        </div>
    </section>

    <section class="table-section">

        <div class="table-heading">
            <div>
                <h2>Daftar Produk</h2>
                <p>Seluruh data yang tersimpan dalam database UMKM.</p>
            </div>

            <input
                type="search"
                id="cariProduk"
                class="search-input"
                placeholder="Cari produk atau kategori..."
                aria-label="Cari produk"
            >
        </div>

        <div class="table-responsive">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="isiTabel">

                <?php if (!empty($produk)): ?>
                    <?php foreach ($produk as $i => $item): ?>

                        <tr data-search="<?= esc(
                            strtolower(
                                $item['nama_produk'] . ' ' .
                                $item['kategori']
                            ),
                            'attr'
                        ) ?>">

                            <td><?= $i + 1 ?></td>

                            <td>
                                <span class="id-badge">
                                    #<?= esc($item['id_penjualan']) ?>
                                </span>
                            </td>

                            <td class="nama-produk">
                                <?= esc($item['nama_produk']) ?>
                            </td>

                            <td>
                                <span class="kategori-badge">
                                    <?= esc($item['kategori']) ?>
                                </span>
                            </td>

                            <td>
                                <?php
                                $stok = (int) $item['stok'];

                                if ($stok === 0) {
                                    $kelasStok = 'stok-habis';
                                } elseif ($stok <= 5) {
                                    $kelasStok = 'stok-sedikit';
                                } else {
                                    $kelasStok = 'stok-tersedia';
                                }
                                ?>

                                <span class="stok-badge <?= $kelasStok ?>">
                                    <?= $stok ?> unit
                                </span>
                            </td>

                            <td>
                                <div class="aksi-tabel">

                                    <a
                                        href="<?= site_url(
                                            'penjualan/edit/' .
                                            $item['id_penjualan']
                                        ) ?>"
                                        class="btn btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="<?= site_url(
                                            'penjualan/hapus/' .
                                            $item['id_penjualan']
                                        ) ?>"
                                        method="post"
                                        class="form-hapus"
                                        data-judul="<?= esc(
                                            $item['nama_produk'],
                                            'attr'
                                        ) ?>"
                                    >
                                        <?= csrf_field() ?>

                                        <button
                                            type="button"
                                            class="btn btn-delete"
                                            onclick="bukaModalHapus(this)"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="data-kosong">
                            Belum ada produk. Silakan tambahkan produk baru.
                        </td>
                    </tr>
                <?php endif; ?>

                <tr id="hasilCariKosong" hidden>
                    <td colspan="6" class="data-kosong">
                        Produk yang dicari tidak ditemukan.
                    </td>
                </tr>

                </tbody>
            </table>
        </div>
    </section>
</main>

<footer class="footer">
    Manajemen Produk UMKM &copy; <?= date('Y') ?>
</footer>

<!-- Modal konfirmasi hapus -->
<div class="modal-overlay" id="modalHapus" aria-hidden="true">
    <div class="modal-box"
         role="dialog"
         aria-modal="true"
         aria-labelledby="judulModal">

        <div class="modal-icon">!</div>

        <h2 id="judulModal">Hapus Produk?</h2>

        <p>
            Apakah kamu yakin ingin menghapus produk
            <strong id="namaProdukHapus"></strong>?
        </p>

        <p class="modal-note">
            Data yang dihapus tidak dapat dikembalikan.
        </p>

        <div class="modal-actions">
            <button
                type="button"
                class="btn btn-cancel"
                onclick="tutupModalHapus()"
            >
                Batal
            </button>

            <button
                type="button"
                class="btn btn-delete"
                onclick="konfirmasiHapus()"
            >
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script>
    let formHapusAktif = null;

    function bukaModalHapus(tombol) {
        formHapusAktif = tombol.closest('form');

        document.getElementById('namaProdukHapus').textContent =
            formHapusAktif.dataset.judul;

        const modal = document.getElementById('modalHapus');
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
    }

    function tutupModalHapus() {
        const modal = document.getElementById('modalHapus');

        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        formHapusAktif = null;
    }

    function konfirmasiHapus() {
        if (formHapusAktif) {
            formHapusAktif.submit();
        }
    }

    document.getElementById('modalHapus').addEventListener(
        'click',
        function (event) {
            if (event.target === this) {
                tutupModalHapus();
            }
        }
    );

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupModalHapus();
        }
    });

    // Pencarian nama produk dan kategori
    const inputCari = document.getElementById('cariProduk');

    inputCari.addEventListener('input', function () {
        const kata = this.value.toLowerCase().trim();

        const baris = document.querySelectorAll(
            '#isiTabel tr[data-search]'
        );

        let ditemukan = 0;

        baris.forEach(function (tr) {
            const cocok = tr.dataset.search.includes(kata);

            tr.hidden = !cocok;

            if (cocok) {
                ditemukan++;
            }
        });

        const barisKosong = document.getElementById('hasilCariKosong');

        barisKosong.hidden = ditemukan > 0 || baris.length === 0;
    });
</script>

</body>
</html>