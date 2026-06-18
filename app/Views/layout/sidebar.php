<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('/') ?>">
        <div class="sidebar-brand-text mx-3">LToko</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item <?= uri_string() === '' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/') ?>">
            <i class="fas fa-fw fa-home"></i>
            <span>Home</span>
        </a>
    </li>

    <?php $isKeranjang = str_starts_with(uri_string(), 'keranjang'); ?>
    <li class="nav-item <?= $isKeranjang ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('keranjang') ?>">
            <i class="fas fa-shopping-cart"></i>
            <span>Keranjang</span>
        </a>
    </li>

    <?php $isCheckout = str_starts_with(uri_string(), 'checkout'); ?>
    <li class="nav-item <?= $isCheckout ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('checkout') ?>">
            <i class="fas fa-truck"></i>
            <span>Checkout Ongkir</span>
        </a>
    </li>

    <?php $isProduk = str_starts_with(uri_string(), 'produk'); ?>
    <li class="nav-item <?= $isProduk ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('produk') ?>">
            <i class="fas fa-box"></i>
            <span>Produk</span>
        </a>
    </li>

    <li class="nav-item <?= uri_string() === 'profile' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('profile') ?>">
            <i class="fas fa-user"></i>
            <span>Profile</span>
        </a>
    </li>
</ul>
