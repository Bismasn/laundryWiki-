<?php
/**
 * UAS Laundry Management System (OOP PHP)
 * Main Router & Layout shell
 */
session_start();

// 1. Load database configuration and OOP classes
require_once 'config/Database.php';
require_once 'classes/Pelanggan.php';
require_once 'classes/Layanan.php';
require_once 'classes/Paket.php';
require_once 'classes/Transaksi.php';

// 2. Initialize Database & OOP Objects
$database = new Database();
$db = $database->getConnection();

$pelangganObj = new Pelanggan($db);
$layananObj = new Layanan($db);
$paketObj = new Paket($db);
$transaksiObj = new Transaksi($db);

// 3. Handle Actions (POST / GET triggers)
$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Supported views list
$allowedPages = ['dashboard', 'pelanggan', 'layanan', 'paket', 'transaksi'];
if (!in_array($page, $allowedPages)) {
    $page = 'dashboard';
}

if (!empty($action)) {
    $success = false;
    $msg = '';

    switch ($action) {
        // Pelanggan Actions
        case 'add_pelanggan':
            $success = $pelangganObj->create($_POST['nama'], $_POST['telepon'], $_POST['alamat']);
            $msg = $success ? 'Pelanggan baru berhasil didaftarkan!' : 'Gagal mendaftarkan pelanggan. Cek kembali isian formulir.';
            break;
        case 'update_pelanggan':
            $success = $pelangganObj->update($_POST['id'], $_POST['nama'], $_POST['telepon'], $_POST['alamat']);
            $msg = $success ? 'Data pelanggan berhasil diperbarui!' : 'Gagal memperbarui data pelanggan.';
            break;
        case 'delete_pelanggan':
            $success = $pelangganObj->delete($_GET['id']);
            $msg = $success ? 'Pelanggan berhasil dihapus.' : 'Gagal menghapus pelanggan.';
            break;

        // Layanan Actions
        case 'add_layanan':
            $success = $layananObj->create($_POST['nama_layanan'], $_POST['harga_per_kg']);
            $msg = $success ? 'Jenis layanan berhasil ditambahkan!' : 'Gagal menambahkan layanan.';
            break;
        case 'update_layanan':
            $success = $layananObj->update($_POST['id'], $_POST['nama_layanan'], $_POST['harga_per_kg']);
            $msg = $success ? 'Data layanan berhasil diperbarui!' : 'Gagal memperbarui layanan.';
            break;
        case 'delete_layanan':
            $success = $layananObj->delete($_GET['id']);
            $msg = $success ? 'Layanan berhasil dihapus.' : 'Gagal menghapus layanan.';
            break;

        // Paket Actions
        case 'add_paket':
            $success = $paketObj->create($_POST['nama_paket'], $_POST['biaya_tambahan'], $_POST['durasi_hari']);
            $msg = $success ? 'Paket laundry berhasil ditambahkan!' : 'Gagal menambahkan paket laundry.';
            break;
        case 'update_paket':
            $success = $paketObj->update($_POST['id'], $_POST['nama_paket'], $_POST['biaya_tambahan'], $_POST['durasi_hari']);
            $msg = $success ? 'Data paket berhasil diperbarui!' : 'Gagal memperbarui paket.';
            break;
        case 'delete_paket':
            $success = $paketObj->delete($_GET['id']);
            $msg = $success ? 'Paket berhasil dihapus.' : 'Gagal menghapus paket.';
            break;

        // Transaksi Actions
        case 'add_transaksi':
            $success = $transaksiObj->create(
                $_POST['id_pelanggan'],
                $_POST['id_layanan'],
                $_POST['id_paket'],
                $_POST['berat'],
                $_POST['tanggal_masuk'],
                $_POST['status_transaksi'],
                $_POST['status_pembayaran']
            );
            $msg = $success ? 'Order laundry berhasil dibuat!' : 'Gagal membuat transaksi baru. Periksa kelengkapan input.';
            break;
        case 'update_transaksi':
            $success = $transaksiObj->update(
                $_POST['id'],
                $_POST['id_pelanggan'],
                $_POST['id_layanan'],
                $_POST['id_paket'],
                $_POST['berat'],
                $_POST['tanggal_masuk'],
                $_POST['status_transaksi'],
                $_POST['status_pembayaran']
            );
            $msg = $success ? 'Transaksi berhasil diperbarui!' : 'Gagal memperbarui transaksi.';
            break;
        case 'delete_transaksi':
            $success = $transaksiObj->delete($_GET['id']);
            $msg = $success ? 'Transaksi laundry berhasil dihapus.' : 'Gagal menghapus transaksi.';
            break;
        case 'quick_status':
            $success = $transaksiObj->updateStatus($_POST['id'], $_POST['status_transaksi']);
            $msg = $success ? 'Status pengerjaan berhasil diperbarui!' : 'Gagal mengubah status pengerjaan.';
            break;
        case 'quick_payment':
            $success = $transaksiObj->updatePembayaran($_POST['id'], $_POST['status_pembayaran']);
            $msg = $success ? 'Status pembayaran berhasil diperbarui!' : 'Gagal mengubah status pembayaran.';
            break;
    }

    $_SESSION['flash_msg'] = $msg;
    $_SESSION['flash_type'] = $success ? 'success' : 'danger';

    // Post-Redirect-Get to avoid double form submissions
    header("Location: index.php?page=" . $page);
    exit();
}

// 4. Metadata based on target page (SEO & UI info)
$pageTitle = "Dashboard";
$pageDesc = "Pantau statistik pendapatan, antrean laundry, dan manajemen transaksi secara real-time.";

switch ($page) {
    case 'pelanggan':
        $pageTitle = "Data Pelanggan";
        $pageDesc = "Registrasi dan pengelolaan data master pelanggan laundry.";
        break;
    case 'layanan':
        $pageTitle = "Layanan Laundry";
        $pageDesc = "Atur variasi jenis jasa cuci/setrika serta tarif per kilogram.";
        break;
    case 'paket':
        $pageTitle = "Paket Kecepatan";
        $pageDesc = "Kelola durasi pengerjaan dan biaya tambahan paket express/regular.";
        break;
    case 'transaksi':
        $pageTitle = "Transaksi Order";
        $pageDesc = "Catat order masuk, lacak proses laundry, dan konfirmasi pembayaran.";
        break;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageDesc) ?>">
    <title><?= htmlspecialchars($pageTitle) ?> | CleanFlow Laundry Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* custom adjustment untuk sidebar murni CSS ringan agar layout konsisten */
        @media (min-width: 768px) {
            .sidebar-sticky {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 100;
                padding: 48px 0 0;
                box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
            }
            main { margin-left: 240px; }
        }
    </style>
</head>
<body class="bg-light">

    <div class="container-fluid">
        <div class="row">
            
            <aside class="col-md-3 col-lg-2 d-md-block bg-dark text-white sidebar-sticky p-3" style="min-width: 240px;">
                <div class="d-flex align-items-center mb-4 px-2">
                    <div class="bg-primary text-white rounded p-2 fw-bold me-2">LW</div>
                    <span class="fs-5 fw-bold text-light">LaundryWiki</span>
                </div>

                <div class="px-2 my-2">
                    <a href="index.php?page=transaksi&add=1" 
                    class="btn w-100 d-flex align-items-center justify-content-center py-2.5 px-2 gap-2 <?= $page === 'transaksi' ? 'btn-primary text-white fw-bold' : 'btn-outline-light text-white' ?>" 
                    style="background-color: #0d6efd !important; border-color: #0d6efd !important; color: #ffffff !important; font-weight: 500; border-radius: 8px;"
                    <?= $page === 'transaksi' ? 'data-bs-toggle="modal" data-bs-target="#modalTransaksi"' : '' ?>>
                        <span>🛒</span> 
                        <span>Buat Pesanan Baru</span>
                    </a>
                </div>

                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item mb-1">
                        <a href="index.php?page=dashboard" class="nav-link <?= $page === 'dashboard' ? 'active text-white' : 'text-white-50' ?>">
                            <span class="me-2">📊</span> Dashboard
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="index.php?page=pelanggan" class="nav-link <?= $page === 'pelanggan' ? 'active text-white' : 'text-white-50' ?>">
                            <span class="me-2">👥</span> Pelanggan
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="index.php?page=layanan" class="nav-link <?= $page === 'layanan' ? 'active text-white' : 'text-white-50' ?>">
                            <span class="me-2">🧺</span> Layanan
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="index.php?page=paket" class="nav-link <?= $page === 'paket' ? 'active text-white' : 'text-white-50' ?>">
                            <span class="me-2">⚡</span> Paket
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="index.php?page=transaksi" class="nav-link <?= $page === 'transaksi' ? 'active text-white' : 'text-white-50' ?>">
                            <span class="me-2">🛒</span> Transaksi Laundry
                        </a>
                        </li>
                    </ul>
                
                <hr class="text-secondary mt-4">
                <div class="small text-white-50 px-2 mt-auto">
                    <p class="mb-0">&copy; 2026 LaundryWiki</p>
                    <p class="mb-0" style="font-size: 0.75rem; opacity: 0.6;">UAS Pemrograman Web</p>
                </div>
            </aside>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                
                <header class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4 flex-wrap">
                    <div>
                        <h1 class="h2 text-dark mb-1" id="mainHeading"><?= htmlspecialchars($pageTitle) ?></h1>
                        <p class="text-muted small mb-0"><?= htmlspecialchars($pageDesc) ?></p>
                    </div>
                    <div class="badge bg-white text-dark border p-2 fs-6 shadow-sm">
                        📅 <?= date('d M Y') ?>
                    </div>
                </header>

                <?php if (isset($_SESSION['flash_msg'])): ?>
                    <div class="alert alert-<?= $_SESSION['flash_type'] ?> alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
                        <div class="me-2">
                            <?= $_SESSION['flash_type'] === 'success' ? '✅' : '❌' ?>
                        </div>
                        <div>
                            <?= htmlspecialchars($_SESSION['flash_msg']) ?>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php 
                    unset($_SESSION['flash_msg']);
                    unset($_SESSION['flash_type']);
                    ?>
                <?php endif; ?>

                <section class="page-body">
                    <?php include 'views/' . $page . '.php'; ?>
                </section>
                
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/app.js"></script>
</body>
</html>
