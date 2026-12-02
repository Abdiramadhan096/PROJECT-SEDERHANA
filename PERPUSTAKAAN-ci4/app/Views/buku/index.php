<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Buku Perpustakaan</title>
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>

<nav class="navbar">
    <a href="<?= site_url('buku') ?>" class="brand">
        📚 Perpustakaan
    </a>
    <span class="nav-info">Sistem Manajemen Buku</span>
</nav>

<main class="container">
    <section class="card">

        <div class="page-header">
            <div>
                <h1>Manajemen Buku</h1>
                <p class="subtitle">
                    Kelola data buku perpustakaan dengan mudah.
                </p>
            </div>

            <a href="<?= site_url('buku/tambah') ?>"
               class="btn btn-primary">
                + Tambah Buku
            </a>
        </div>

        <?php if ($pesan = session()->getFlashdata('success')): ?>
            <div class="alert"><?= esc($pesan) ?></div>
        <?php endif; ?>

        <?php if ($pesan = session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= esc($pesan) ?></div>
        <?php endif; ?>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Tahun Terbit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($bukus)): ?>
                        <?php foreach ($bukus as $i => $buku): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($buku['judul']) ?></td>
                                <td><?= esc($buku['penulis']) ?></td>
                                <td><?= esc($buku['tahun_terbit']) ?></td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn-warning"
                                           href="<?= site_url('buku/edit/' . $buku['id_buku']) ?>">
                                            Edit
                                        </a>

                                        <form
                                            action="<?= site_url('buku/hapus/' . $buku['id_buku']) ?>"
                                            method="post"
                                            onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit"
                                                    class="btn btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <h3>Belum Ada Data Buku</h3>
                                    <p>Silakan tambahkan buku pertama kamu.</p>
                                    <a href="<?= site_url('buku/tambah') ?>"
                                       class="btn btn-primary">
                                        + Tambah Buku
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>
</main>

</body>
</html>