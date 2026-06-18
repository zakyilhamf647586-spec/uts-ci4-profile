<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800"><?= esc($title ?? 'Produk') ?></h1>
        <p class="text-muted mb-0">Kelola data produk: tambah, ubah, hapus, dan unduh PDF.</p>
    </div>
    <div class="d-flex" style="gap: .5rem;">
        <a href="<?= site_url('produk/download') ?>" target="_blank" class="btn btn-success">
            <i class="fas fa-download mr-1"></i> Download Data
        </a>
        <a href="<?= site_url('produk/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Produk
        </a>
    </div>
</div>

<?php $success = session()->getFlashdata('success'); ?>
<?php if ($success) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc($success) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Data Product</h6>
        <span class="badge badge-primary"><?= count($products ?? []) ?> produk</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 70px;">#</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Foto</th>
                        <th>Dibuat</th>
                        <th style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (! empty($products)) : ?>
                        <?php $no = 1; foreach ($products as $product) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($product['nama']) ?></td>
                                <td><?= number_to_currency((float) $product['harga'], 'IDR') ?></td>
                                <td><?= esc($product['jumlah']) ?></td>
                                <td><?= esc($product['foto'] ?? '-') ?></td>
                                <td><?= esc($product['created_at'] ?? '-') ?></td>
                                <td>
                                    <a href="<?= site_url('produk/edit/' . $product['id']) ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <?= form_open('produk/delete/' . $product['id'], ['class' => 'd-inline']) ?>
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data produk ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?= form_close() ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Data product belum tersedia.</td>
                        </tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
