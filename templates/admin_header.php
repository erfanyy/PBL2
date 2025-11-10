<?php
session_start();

if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: /inlet/admin/index.php?error=Anda harus login terlebih dahulu.");
    exit;
}
$admin_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Panel'; ?> - InLET Lab</title>

    <link rel="stylesheet" href="assets/compiled/css/app.css">
    <link rel="stylesheet" href="assets/compiled/css/app-dark.css">
    
    <link rel="shortcut icon" href="assets/static/images/logo/favicon.svg" type="image/x-icon">
    <link rel="shortcut icon" href="assets/static/images/logo/favicon.png" type="image/png">
</head>

<body>
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="logo">
                            <a href="dashboard.php">InLET Admin</a>
                        </div>
                        <div class="sidebar-toggler x">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>

                        <li class="sidebar-item <?php echo ($admin_page == 'dashboard.php') ? 'active' : ''; ?>">
                            <a href="dashboard.php" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?php echo ($admin_page == 'manage_staff.php') ? 'active' : ''; ?>">
                            <a href="manage_staff.php" class='sidebar-link'>
                                <i class="bi bi-people-fill"></i>
                                <span>Kelola Anggota</span>
                            </a>
                        </li>
                        
                        <li class="sidebar-item <?php echo ($admin_page == 'manage_pillars.php') ? 'active' : ''; ?>">
                            <a href="manage_pillars.php" class='sidebar-link'>
                                <i class="bi bi-columns-gap"></i>
                                <span>Kelola Pilar</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?php echo ($admin_page == 'manage_product.php') ? 'active' : ''; ?>">
                            <a href="manage_product.php" class='sidebar-link'>
                                <i class="bi bi-box-seam-fill"></i>
                                <span>Kelola Produk</span>
                            </a>
                        </li>
                        
                        <li class="sidebar-item <?php echo ($admin_page == 'manage_hardware.php') ? 'active' : ''; ?>">
                            <a href="manage_hardware.php" class='sidebar-link'>
                                <i class="bi bi-hdd-stack-fill"></i>
                                <span>Kelola Perangkat</span>
                            </a>
                        </li>
                        
                        <li class="sidebar-item <?php echo ($admin_page == 'manage_berita.php') ? 'active' : ''; ?>">
                            <a href="manage_berita.php" class='sidebar-link'>
                                <i class="bi bi-newspaper"></i>
                                <span>Kelola Berita</span>
                            </a>
                        </li>
                        
                        <li class="sidebar-item <?php echo ($admin_page == 'manage_links.php') ? 'active' : ''; ?>">
                            <a href="manage_links.php" class='sidebar-link'>
                                <i class="bi bi-youtube"></i>
                                <span>Kelola Video</span>
                            </a>
                        </li>
                        
                        <li class="sidebar-item <?php echo ($admin_page == 'manage_partners.php') ? 'active' : ''; ?>">
                            <a href="manage_partners.php" class='sidebar-link'>
                                <i class="bi bi-briefcase-fill"></i>
                                <span>Kelola Mitra</span>
                            </a>
                        </li>

                        <li class="sidebar-title">Akun</li>
                        
                        <li class="sidebar-item">
                            <a href="logout.php" class='sidebar-link text-danger'>
                                <i class="bi bi-box-arrow-right text-danger"></i>
                                <span>Logout (<?php echo htmlspecialchars($_SESSION['admin_username']); ?>)</span>
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
        
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>