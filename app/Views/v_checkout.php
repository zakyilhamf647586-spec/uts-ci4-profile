<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800"><?= esc($title ?? 'Checkout') ?></h1>
        <p class="text-muted mb-0">Gunakan RajaOngkir untuk menghitung biaya pengiriman.</p>
    </div>
    <div class="d-flex" style="gap: .5rem;">
        <a class="btn btn-secondary" href="<?= base_url('keranjang') ?>">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Keranjang
        </a>
        <a class="btn btn-outline-primary" href="<?= base_url('/') ?>">
            <i class="fas fa-home mr-1"></i> Home
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Parameter Webservice</h6>
            </div>
            <div class="card-body">
                <?= form_open('checkout', ['method' => 'get']) ?>
                    <div class="form-group">
                        <label for="search">Search Destination</label>
                        <input type="text" name="search" id="search" class="form-control" value="<?= esc($search) ?>" placeholder="semarang">
                        <small class="form-text text-muted">Contoh bawaan: semarang</small>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="origin">Origin ID</label>
                            <input type="text" name="origin" id="origin" class="form-control" value="<?= esc($origin) ?>" placeholder="64999">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="destination">Destination ID</label>
                            <input type="text" name="destination" id="destination" class="form-control" value="<?= esc($destination) ?>" placeholder="65042">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="weight">Weight (gram)</label>
                            <input type="number" name="weight" id="weight" class="form-control" value="<?= esc($weight) ?>" min="1">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="courier">Courier</label>
                            <select name="courier" id="courier" class="form-control">
                                <?php foreach (['jne' => 'JNE', 'pos' => 'POS', 'tiki' => 'TIKI'] as $value => $label) : ?>
                                    <option value="<?= esc($value) ?>" <?= $courier === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search mr-1"></i> Cek Ongkir
                    </button>
                <?= form_close() ?>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Hasil Search Destination</h6>
            </div>
            <div class="card-body">
                <?php if (! empty($destinationResponse) && empty($destinationResponse['success'])) : ?>
                    <div class="alert alert-warning mb-0">
                        <?= esc($destinationResponse['message'] ?? 'Gagal mengambil data destination.') ?>
                    </div>
                <?php elseif (! empty($destinations)) : ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 120px;">ID</th>
                                    <th>Lokasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($destinations as $destinationItem) : ?>
                                    <tr>
                                        <td><?= esc($destinationItem['id']) ?></td>
                                        <td><?= esc($destinationItem['label']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else : ?>
                    <div class="alert alert-info mb-0">
                        Data destination belum tersedia. Coba klik <strong>Cek Ongkir</strong>.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Ringkasan Checkout</h6>
                <span class="badge badge-primary"><?= count($items ?? []) ?> item</span>
            </div>
            <div class="card-body">
                <?php if (! empty($items)) : ?>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item) : ?>
                                    <tr>
                                        <td><?= esc($item['name']) ?></td>
                                        <td><?= esc($item['qty']) ?></td>
                                        <td><?= number_to_currency((float) $item['price'], 'IDR') ?></td>
                                        <td><?= number_to_currency((float) $item['subtotal'], 'IDR') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="service-select" class="font-weight-bold">Pilih Layanan Ongkir</label>
                            <select id="service-select" class="form-control">
                                <?php if (! empty($costs)) : ?>
                                    <?php foreach ($costs as $cost) : ?>
                                        <option value="<?= esc($cost['cost']) ?>" <?= ((float) $selectedOngkir === (float) $cost['cost']) ? 'selected' : '' ?>>
                                            <?= esc($cost['service'] ?: '-') ?>
                                            <?= $cost['description'] !== '' ? ' - ' . esc($cost['description']) : '' ?>
                                            <?= $cost['etd'] !== '' ? ' (' . esc($cost['etd']) . ')' : '' ?>
                                            - <?= number_to_currency((float) $cost['cost'], 'IDR') ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <option value="0">Data ongkir tidak tersedia</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Keterangan</label>
                            <div class="border rounded p-3 bg-light h-100">
                                <?php if (! empty($costResponse) && empty($costResponse['success'])) : ?>
                                    <div class="text-danger"><?= esc($costResponse['message'] ?? 'Gagal menghitung ongkir.') ?></div>
                                <?php elseif (! empty($costs)) : ?>
                                    <div><strong>Origin:</strong> <?= esc($origin) ?></div>
                                    <div><strong>Destination:</strong> <?= esc($destination) ?></div>
                                    <div><strong>Weight:</strong> <?= esc($weight) ?> gram</div>
                                    <div><strong>Courier:</strong> <?= esc(strtoupper($courier)) ?></div>
                                <?php else : ?>
                                    <div class="text-muted">Silakan cek ongkir dengan parameter di sebelah kiri.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" id="ongkir-input" value="<?= esc($selectedOngkir) ?>">

                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tr>
                                <th style="width: 180px;">Subtotal</th>
                                <td id="subtotal-label"><?= number_to_currency((float) $subtotal, 'IDR') ?></td>
                            </tr>
                            <tr>
                                <th>Ongkir</th>
                                <td id="ongkir-label"><?= number_to_currency((float) $selectedOngkir, 'IDR') ?></td>
                            </tr>
                            <tr class="border-top">
                                <th class="text-primary">Total Bayar</th>
                                <td class="font-weight-bold text-primary" id="grand-total-label"><?= number_to_currency((float) $grandTotal, 'IDR') ?></td>
                            </tr>
                        </table>
                    </div>
                <?php else : ?>
                    <div class="alert alert-warning mb-0">Keranjang masih kosong. Silakan tambahkan produk terlebih dahulu.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(function () {
    let subtotal = Number(<?= json_encode((float) $subtotal) ?>);
    let ongkir = Number(<?= json_encode((float) $selectedOngkir) ?>);

    const $serviceSelect = $('#service-select');
    const $ongkirLabel = $('#ongkir-label');
    const $grandTotalLabel = $('#grand-total-label');
    const $ongkirInput = $('#ongkir-input');

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(Number(value) || 0);
    }

    function hitungTotal() {
        const total = subtotal + ongkir;
        $ongkirLabel.text(formatRupiah(ongkir));
        $grandTotalLabel.text(formatRupiah(total));
        if ($ongkirInput.length) {
            $ongkirInput.val(ongkir);
        }
    }

    if ($serviceSelect.length) {
        $serviceSelect.on('change', function () {
            ongkir = parseInt($(this).val() || '0', 10);
            if (Number.isNaN(ongkir)) {
                ongkir = 0;
            }
            hitungTotal();
        });
    }

    hitungTotal();
});
</script>
<?= $this->endSection() ?>
