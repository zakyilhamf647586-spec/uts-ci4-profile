<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800">History Transaksi</h1>

<div class="card shadow mb-4">
    <div class="card-body">

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Total Harga</th>
                    <th>Alamat</th>
                    <th>Ongkir</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($transaksi as $row): ?>

                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['username']; ?></td>
                    <td><?= $row['total_harga']; ?></td>
                    <td><?= $row['alamat']; ?></td>
                    <td><?= $row['ongkir']; ?></td>
                    <td><?= $row['status']; ?></td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>

    </div>
</div>

<?= $this->endSection() ?>