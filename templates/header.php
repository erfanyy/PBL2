<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'InLET Lab - Polinema'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-white bg-white fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <img src="uploads/logo-inlet.png" alt="InLET Logo" style="height: 30px; margin-right: 10px;">

        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'research_product.php') ? 'active' : ''; ?>" href="research_product.php">Prototypes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'staff.php') ? 'active' : ''; ?>" href="staff.php">Our Team</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'berita.php') ? 'active' : ''; ?>" href="berita.php">News</a>
                </li>
            </ul>
            
            <div class="d-flex">
                <a href="research_product.php" class="btn btn-primary-orange me-2">Shop Now</a>
                <a href="admin/index.php" class="btn btn-outline-light">Admin Login</a>
            </div>
            
        </div>
    </div>
</nav>

<main>