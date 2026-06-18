<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800"><?= esc($title ?? 'Keranjang') ?></h1>
        <p class="text-muted mb-0">Kelola daftar produk yang akan dibeli.</p>
    </div>
    <div class="d-flex" style="gap: .5rem;">
        <a class="btn btn-secondary" href="<?= base_url('/') ?>">
            <i class="fas fa-arrow-left mr-1"></i> Kembali Belanja
        </a>
        <a class="btn btn-primary" href="<?= base_url('checkout') ?>">
            <i class="fas fa-truck mr-1"></i> Checkout Ongkir
        </a>
    </div>
</div>

<?php $success = session()->getFlashdata('success'); ?>
<?php if ($success) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $success ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Data Keranjang</h6>
        <a class="btn btn-warning btn-sm" href="<?= base_url('keranjang/clear') ?>">Kosongkan Keranjang</a>
    </div>
    <div class="card-body">
        <?= form_open('keranjang/edit') ?>
        <div class="table-responsive">
            <table class="table table-bordered datatable">
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Foto</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Subtotal</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    if (! empty($items)) :
                        foreach ($items as $item) :
                    ?>
                        <tr>
                            <td><?= esc($item['name']) ?></td>
                            <td>
                                <?php
                                $foto = $item['options']['foto'] ?? '';
                                $img = base_url('assets/img/undraw_rocket.svg');
                                if ($foto && file_exists(FCPATH . 'img/' . $foto)) {
                                    $img = base_url('img/' . $foto);
                                }
                                ?>
                                <img src="<?= $img ?>" width="100px" alt="<?= esc($item['name']) ?>">
                            </td>
                            <td><?= number_to_currency((float) $item['price'], 'IDR') ?></td>
                            <td><input type="number" min="1" name="qty<?= $i++ ?>" class="form-control" value="<?= esc($item['qty']) ?>"></td>
                            <td><?= number_to_currency((float) $item['subtotal'], 'IDR') ?></td>
                            <td>
                                <a href="<?= base_url('keranjang/delete/' . $item['rowid']) ?>" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php
                        endforeach;
                    else :
                    ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Keranjang masih kosong.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="alert alert-info">
            <?= 'Total = ' . number_to_currency((float) $total, 'IDR') ?>
        </div>

        <button type="submit" class="btn btn-primary">Perbarui Keranjang</button>
        <?= form_close() ?>
    </div>
</div>

<?= $this->endSection() ?>
