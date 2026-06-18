<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800"><?= esc($title ?? 'Form Produk') ?></h1>
        <p class="text-muted mb-0">Isi data produk dengan benar untuk menyimpan perubahan.</p>
    </div>
    <a href="<?= site_url('produk') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<?php if (isset($validation)) : ?>
    <div class="alert alert-danger" role="alert">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<?php
$product = $product ?? [];
?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= esc($title ?? 'Form Produk') ?></h6>
    </div>
    <div class="card-body">
        <?= form_open($action, ['class' => 'row']) ?>
            <div class="form-group col-md-6">
                <?= form_label('Nama Produk', 'nama') ?>
                <?= form_input([
                    'name'        => 'nama',
                    'id'          => 'nama',
                    'class'       => 'form-control',
                    'value'       => set_value('nama', $product['nama'] ?? ''),
                    'placeholder' => 'Contoh: ASUS TUF A15',
                ]) ?>
            </div>

            <div class="form-group col-md-6">
                <?= form_label('Harga', 'harga') ?>
                <?= form_input([
                    'name'        => 'harga',
                    'id'          => 'harga',
                    'type'        => 'number',
                    'step'        => 'any',
                    'class'       => 'form-control',
                    'value'       => set_value('harga', $product['harga'] ?? ''),
                    'placeholder' => 'Contoh: 10899000',
                ]) ?>
            </div>

            <div class="form-group col-md-6">
                <?= form_label('Jumlah', 'jumlah') ?>
                <?= form_input([
                    'name'        => 'jumlah',
                    'id'          => 'jumlah',
                    'type'        => 'number',
                    'step'        => '1',
                    'class'       => 'form-control',
                    'value'       => set_value('jumlah', $product['jumlah'] ?? ''),
                    'placeholder' => 'Contoh: 5',
                ]) ?>
            </div>

            <div class="form-group col-md-6">
                <?= form_label('Foto', 'foto') ?>
                <?= form_input([
                    'name'        => 'foto',
                    'id'          => 'foto',
                    'class'       => 'form-control',
                    'value'       => set_value('foto', $product['foto'] ?? ''),
                    'placeholder' => 'Nama file foto (opsional)',
                ]) ?>
                <small class="text-muted">Boleh dikosongkan jika belum ada foto.</small>
            </div>

            <div class="form-group col-12 mt-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
                <a href="<?= site_url('produk') ?>" class="btn btn-light">Batal</a>
            </div>
        <?= form_close() ?>
    </div>
</div>

<?= $this->endSection() ?>
