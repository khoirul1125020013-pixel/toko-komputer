<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'Toko Komputer' ?> — Sistem Manajemen</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            color: #334155;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar Styling */
        .navbar-custom {
            background-color: #0f172a; /* Slate dark modern */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.65rem 1.25rem;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand i {
            color: #38bdf8;
            font-size: 1.35rem;
        }

        .nav-link-custom {
            color: #cbd5e1 !important;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.5rem 0.9rem !important;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.45rem;
            margin-right: 0.25rem;
        }

        .nav-link-custom:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.08);
        }

        .nav-link-custom.active {
            color: #ffffff !important;
            background-color: #2563eb; /* Royal blue highlight */
        }

        /* User Badge */
        .user-profile-box {
            background-color: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 0.35rem 0.75rem;
            border-radius: 50rem;
        }

        .user-avatar {
            width: 28px;
            height: 28px;
            background-color: #38bdf8;
            color: #0f172a;
            font-weight: 700;
            font-size: 0.8rem;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Main Content Area */
        main {
            flex: 1;
        }

        .content-wrapper {
            background-color: #ffffff;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.03);
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
        }

        footer {
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>
    <?php if (session('user_id')): ?>
        <?php $uri = service('uri'); ?>
        <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
            <div class="container-fluid px-lg-3">
                <!-- Brand Logo -->
                <a class="navbar-brand" href="<?= site_url('/') ?>">
                    <i class="bi bi-pc-display-horizontal"></i>
                    <span>Toko Komputer</span>
                </a>

                <!-- Mobile Hamburger Button -->
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navigation Menu -->
                <div class="collapse navbar-collapse" id="navbarMain">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom <?= ($uri->getSegment(1) == '') ? 'active' : '' ?>" href="<?= site_url('/') ?>">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom <?= ($uri->getSegment(1) == 'barang') ? 'active' : '' ?>" href="<?= site_url('barang') ?>">
                                <i class="bi bi-box-seam"></i> Barang
                            </a>
                        </li>
                        <!-- Menu Transaksi Baru -->
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom <?= ($uri->getSegment(1) == 'transaksi') ? 'active' : '' ?>" href="<?= site_url('transaksi') ?>">
                                <i class="bi bi-cart-check"></i> Transaksi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom <?= ($uri->getSegment(1) == 'laporan') ? 'active' : '' ?>" href="<?= site_url('laporan') ?>">
                                <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                            </a>
                        </li>
                    </ul>

                    <!-- User Info & Logout -->
                    <div class="d-flex align-items-center gap-3 mt-2 mt-lg-0">
                        <div class="user-profile-box d-flex align-items-center gap-2 text-white">
                            <span class="user-avatar">
                                <?= strtoupper(substr(esc(session('nama')), 0, 1)) ?>
                            </span>
                            <div class="d-flex flex-column lh-1">
                                <span class="fw-semibold" style="font-size: 0.85rem;"><?= esc(session('nama')) ?></span>
                                <small class="text-info" style="font-size: 0.7rem;"><?= ucfirst(esc(session('role'))) ?></small>
                            </div>
                        </div>

                        <form action="<?= site_url('logout') ?>" method="post" class="m-0">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 d-flex align-items-center gap-1" onclick="return confirm('Yakin ingin keluar?')">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    <?php endif ?>

    <!-- Main Content -->
    <main class="container py-4">
        <!-- Alert Success -->
        <?php if (session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div><?= esc(session('success')) ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif ?>

        <!-- Alert Error -->
        <?php if (session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div><?= esc(session('error')) ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif ?>

        <!-- Konten Halaman -->
        <div class="<?= session('user_id') ? 'content-wrapper' : '' ?>">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <!-- Footer -->
    <?php if (session('user_id')): ?>
        <footer class="py-3 mt-auto">
            <div class="container text-center">
                &copy; <?= date('Y') ?> <strong>Toko Komputer</strong> — Sistem Informasi Penjualan & Inventaris
            </div>
        </footer>
    <?php endif ?>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>