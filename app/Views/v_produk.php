<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= esc($title ?? 'Produk') ?></h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Data Product</h6>
        <span class="badge badge-primary"><?= count($products ?? []) ?> produk</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 70px;">#</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Foto</th>
                        <th>Dibuat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (! empty($products)) : ?>
                        <?php $no = 1; foreach ($products as $product) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($product['nama']) ?></td>
                                <td>Rp <?= number_format((float) $product['harga'], 0, ',', '.') ?></td>
                                <td><?= esc($product['jumlah']) ?></td>
                                <td><?= esc($product['foto'] ?? '-') ?></td>
                                <td><?= esc($product['created_at'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Data product belum tersedia.</td>
                        </tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
