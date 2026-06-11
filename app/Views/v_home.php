<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800"><?= esc($title ?? 'Home') ?></h1>
        <p class="text-muted mb-0">Pilih produk dan tambahkan ke keranjang belanja.</p>
    </div>
    <a href="<?= base_url('keranjang') ?>" class="btn btn-outline-primary">
        <i class="fas fa-shopping-cart mr-1"></i> Lihat Keranjang
    </a>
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

<?php if (! empty($products)) : ?>
    <div class="row">
        <?php foreach ($products as $item) : ?>
            <?php
                $foto = $item['foto'] ?? '';
                $image = base_url('assets/img/undraw_rocket.svg');
                if ($foto && file_exists(FCPATH . 'img/' . $foto)) {
                    $image = base_url('img/' . $foto);
                }
            ?>
            <div class="col-xl-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="<?= $image ?>" class="card-img-top" alt="<?= esc($item['nama']) ?>" style="height: 180px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-1"><?= esc($item['nama']) ?></h5>
                        <p class="text-muted mb-1">Stok: <?= esc($item['jumlah']) ?></p>
                        <p class="font-weight-bold text-primary mb-3"><?= number_to_currency((float) $item['harga'], 'IDR') ?></p>

                        <?= form_open('keranjang', ['class' => 'mt-auto']) ?>
                            <?= form_hidden([
                                'id'    => $item['id'],
                                'nama'  => $item['nama'],
                                'harga' => $item['harga'],
                                'foto'  => $item['foto'],
                            ]) ?>
                            <button type="submit" class="btn btn-info rounded-pill btn-block">Beli</button>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>
<?php else : ?>
    <div class="alert alert-warning">Data produk belum tersedia.</div>
<?php endif; ?>

<?= $this->endSection() ?>
