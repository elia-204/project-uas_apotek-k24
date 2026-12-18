<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $judulHalaman = (isset($title) && is_string($title)) ? $title : 'Dashboard'; ?>
    <title><?= esc($judulHalaman) ?> · Apotek K24</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root { --k24: #15803d; --k24-dark: #166534; --bs-primary: #15803d; --bs-primary-rgb: 21, 128, 61; --bs-link-color: #166534; }
        body { min-height: 100vh; display: flex; flex-direction: column; background-color: #f8f9fa; }
        .btn-primary { --bs-btn-bg: var(--k24); --bs-btn-border-color: var(--k24); --bs-btn-hover-bg: var(--k24-dark); --bs-btn-hover-border-color: var(--k24-dark); --bs-btn-active-bg: var(--k24-dark); --bs-btn-active-border-color: var(--k24-dark); }
        .btn-outline-primary { --bs-btn-color: var(--k24); --bs-btn-border-color: var(--k24); --bs-btn-hover-bg: var(--k24); --bs-btn-hover-border-color: var(--k24); }
        .wrapper { display: flex; flex: 1; overflow-x: hidden; }
        #sidebar { min-width: 250px; max-width: 250px; background: #ffffff; border-right: 1px solid #dee2e6; overflow-y: auto; max-height: 100vh; position: sticky; top: 0; }
        #sidebar .sidebar-header { padding: 18px; background: #f0fdf4; text-align: center; }
        #sidebar ul li a { padding: 10px 15px; font-size: 1.02rem; display: flex; align-items: center; gap: 10px; color: #333; border-radius: 6px; text-decoration: none; margin-bottom: 5px; }
        #sidebar ul li a:hover, #sidebar ul li a.active { background: var(--k24); color: #fff; }
        #content { width: 100%; min-width: 0; padding: 20px; display: flex; flex-direction: column; }
        footer { background-color: #343a40; color: white; padding: 15px; text-align: center; margin-top: auto; }
        @media (max-width: 767.98px) {
            .wrapper { flex-direction: column; }
            #sidebar { min-width: 100%; max-width: 100%; max-height: none; position: static; border-right: 0; border-bottom: 1px solid #dee2e6; }
        }
    </style>
</head>

<body>
    <?php
    $segmen1 = service('uri')->getSegment(1);
    $role    = (string) session()->get('role');

    // [segmen URL, label, ikon, role yang boleh melihat menu]
    $semuaRole     = ['admin', 'apoteker', 'kasir'];
    $adminKasir    = ['admin', 'kasir'];
    $adminApoteker = ['admin', 'apoteker'];
    $menu = [
        ['dashboard', 'Dashboard', 'bi-speedometer2',          $semuaRole],
        ['penjualan', 'Penjualan', 'bi-cart-check',            $adminKasir],
        ['obat',      'Obat',      'bi-capsule',               $adminApoteker],
        ['kategori',  'Kategori',  'bi-tags',                  $adminApoteker],
        ['supplier',  'Supplier',  'bi-truck',                 $adminApoteker],
        ['pembelian', 'Pembelian', 'bi-box-seam',              $adminApoteker],
        ['laporan',   'Laporan',   'bi-file-earmark-bar-graph', $adminApoteker],
        ['users',     'Pengguna',  'bi-gear',                  ['admin']],
    ];
    ?>

    <div class="wrapper">
        <nav id="sidebar" class="d-flex flex-column flex-shrink-0 p-3 bg-white">
            <div class="sidebar-header rounded mb-3">
                <h1 class="bi bi-heart-pulse-fill text-primary m-0"></h1>
                <h4 class="mt-2 mb-0 fw-bold">Apotek K24</h4>
                <small class="text-muted">Buka 24 Jam</small>
            </div>

            <ul class="nav nav-pills flex-column mb-auto list-unstyled">
                <?php foreach ($menu as [$segmen, $label, $ikon, $boleh]): ?>
                    <?php if (! in_array($role, $boleh, true)) { continue; } ?>
                    <?php $aktif = ($segmen1 === $segmen) || ($segmen === 'dashboard' && $segmen1 === ''); ?>
                    <li class="nav-item">
                        <a href="<?= base_url($segmen) ?>" class="nav-link <?= $aktif ? 'active' : '' ?>">
                            <i class="bi <?= $ikon ?>"></i> <?= $label ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div id="content">
            <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow-sm px-4 mb-4">
                <div class="container-fluid">
                    <a class="navbar-brand fw-bold" href="<?= base_url('dashboard') ?>">Sistem Informasi Apotek</a>
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted small d-none d-sm-inline">
                            <i class="bi bi-person-circle"></i> <?= esc((string) session()->get('username')) ?>
                            <span class="badge bg-primary"><?= esc($role) ?></span>
                        </span>
                        <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
                            <i class="bi bi-box-arrow-right"></i> Log-out
                        </a>
                    </div>
                </div>
            </nav>

            <main class="px-md-2 py-2">
                <div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><?= esc($judulHalaman) ?></h1>
                </div>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-1"></i> <?= esc(session()->getFlashdata('success')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-1"></i> <?= esc(session()->getFlashdata('error')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content'); ?>
            </main>
        </div>
    </div>

    <footer>
        <small>Apotek K24 - Sistem Informasi Apotek (CodeIgniter 4) &copy; <?= date('Y') ?></small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
