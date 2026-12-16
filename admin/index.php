<?php
session_start();

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

require_once '../config/koneksi.php';
$db = new Database();
$id_user = $_SESSION['id_user'];
$user = $db->sql("
    SELECT * FROM users
    WHERE id_user = '$id_user'
");
$user = $user[0];
?>

<!doctype html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ReWear Admin</title>

    <!-- Theme Init -->
    <script>
        (() => {
            const root = document.documentElement;
            const storageKey = 'lte-theme';
            let stored = null;

            try {
                stored = localStorage.getItem(storageKey);
            } catch (e) { }

            let theme = 'light';
            if (stored === 'dark' || stored === 'light') {
                theme = stored;
            } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                theme = 'dark';
            }

            root.setAttribute('data-bs-theme', theme);
            root.style.colorScheme = theme;
        })();
    </script>

    <meta name="color-scheme" content="light dark">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource-variable/source-sans-3@5.3.1/index.css">
    <!-- OverlayScrollbars -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="../assets/admin-lte-v4.10.5/dist/css/adminlte.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <!-- Navbar -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <span class="nav-link">ReWear Admin Panel</span>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <!-- Fullscreen -->
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Toggle fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
                        </a>
                    </li>

                    <!--begin::Color Mode Toggle (#6010)-->
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" id="bd-theme" aria-label="Toggle color scheme"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                            <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                            <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme"
                            style="--bs-dropdown-min-width: 8rem">
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center"
                                    data-bs-theme-value="light" aria-pressed="false">
                                    <i class="bi bi-sun-fill me-2"></i>
                                    Light
                                    <i class="bi bi-check-lg ms-auto d-none"></i>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center"
                                    data-bs-theme-value="dark" aria-pressed="false">
                                    <i class="bi bi-moon-fill me-2"></i>
                                    Dark
                                    <i class="bi bi-check-lg ms-auto d-none"></i>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center active"
                                    data-bs-theme-value="auto" aria-pressed="true">
                                    <i class="bi bi-circle-half me-2"></i>
                                    Auto
                                    <i class="bi bi-check-lg ms-auto d-none"></i>
                                </button>
                            </li>
                        </ul>
                    </li>
                    <!--end::Color Mode Toggle-->

                    <!-- Profile -->
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="../assets/admin-lte-v4.10.5/dist/assets/img/avatar.png"
                                class="user-image rounded-circle shadow" alt="Admin">
                            <span class="d-none d-md-inline"><?= htmlspecialchars($user['nama']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <li class="user-header text-bg-primary">
                                <img src="../assets/admin-lte-v4.10.5/dist/assets/img/avatar.png"
                                    class="rounded-circle shadow" alt="Admin">
                                <p>
                                    <?= htmlspecialchars($user['nama']) ?>
                                    <small>Administrator ReWear</small>
                                </p>
                            </li>
                            <li class="user-footer">
                                <a href="../logout.php" class="btn btn-outline-danger float-end"
                                    onclick="return confirm('Yakin ingin Log out?')">
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Sidebar -->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <!-- Brand -->
            <div class="sidebar-brand">
                <a href="index.php?page=dashboard" class="brand-link">
                    <ion-icon name="bag-outline" style="color: #ffffff;"></ion-icon>
                    <span class="brand-text fw-light">ReWear Admin</span>
                </a>
            </div>

            <!-- Sidebar Search -->
            <div class="sidebar-search" role="search">
                <label for="sidebar-search-input" class="visually-hidden">Filter menu</label>
                <input type="search" id="sidebar-search-input" class="form-control form-control-sm"
                    placeholder="Filter menu..." autocomplete="off" data-lte-toggle="sidebar-search"
                    data-lte-target="#navigation">
                <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
                    Menu tidak ditemukan.
                </p>
            </div>

            <!-- Sidebar Menu -->
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false"
                        id="navigation">
                        <li class="nav-header">MENU UTAMA</li>

                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a href="index.php?page=dashboard"
                                class="nav-link <?= (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <!-- Daftar Pengguna -->
                        <li class="nav-item">
                            <a href="index.php?page=daftar_pengguna"
                                class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'daftar_pengguna') ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-people"></i>
                                <p>Daftar Pengguna</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="app-main">
            <!-- Header Halaman -->
            <!-- <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1 class="mb-0 fs-3">
                                <?php
                                if (isset($_GET['page']) && $_GET['page'] == 'produk') {
                                    echo 'Kelola Produk';
                                } elseif (isset($_GET['page']) && $_GET['page'] == 'daftar_pengguna') {
                                    echo 'Daftar Pengguna';
                                } else {
                                    echo 'Dashboard';
                                }
                                ?>
                            </h1>
                        </div>
                        <div class="col-sm-6">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item">
                                        <a href="index.php?page=dashboard">Home</a>
                                    </li>
                                    <li class="breadcrumb-item active">
                                        <?php
                                        if (isset($_GET['page']) && $_GET['page'] == 'produk') {
                                            echo 'Kelola Produk';
                                        } elseif (isset($_GET['page']) && $_GET['page'] == 'daftar_pengguna') {
                                            echo 'Daftar Pengguna';
                                        } else {
                                            echo 'Dashboard';
                                        }
                                        ?>
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- Content -->
            <div class="app-content">
                <div class="container-fluid">
                    <?php require_once 'route.php'; ?>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">Student Marketplace</div>
            <strong>Copyright &copy; 2026 ReWear.</strong>
            All rights reserved.
        </footer>
    </div>

    <!-- OverlayScrollbars Configuration -->
    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };

        document.addEventListener('DOMContentLoaded', function () {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            const isMobile = window.innerWidth <= 992;

            if (sidebarWrapper &&
                globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
                !isMobile) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.5/dist/js/adminlte.min.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>

</html>