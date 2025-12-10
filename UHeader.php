<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security headers
header_remove("X-Powered-By");
header("Cache-Control: max-age=3600, must-revalidate");
header("Content-Security-Policy: frame-ancestors 'self';");

// User session info
$loggedin = false;
$username = "Guest";
$cart_count = 0;

if (isset($_SESSION['username'])) {
    $loggedin = true;
    $username = $_SESSION['username'];

    include 'connect.php';
    $esc_user = mysqli_real_escape_string($con, $username);
    $query = "SELECT SUM(qty) AS total_items FROM tbl_order WHERE username='$esc_user' AND status=0";
    $result = mysqli_query($con, $query);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $cart_count = (int)($row['total_items'] ?? 0);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Adoptoverse | A whole universe for pet lovers.</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="assets/images/logo_white.png">
     <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,600,700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css?v=1.0">
    <style>
        html {
            -webkit-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }
        .ftco_navbar { background: #687a5aff !important; transition: background 0.3s ease; }
        .ftco_navbar .nav-link { color: #fff !important; font-weight: 600; margin: 0 10px; position: relative; }
        .ftco_navbar .nav-link::after { content: ""; position: absolute; left: 0; bottom: -6px; width: 0%; height: 3px; background: #fff; transition: 0.3s; }
        .ftco_navbar .nav-link:hover::after, .ftco_navbar .nav-item.active .nav-link::after { width: 100%; }
        .ftco_navbar .navbar-brand img { height: 70px; }
        .user-info { color: #fff; font-weight: 600; margin-left: 20px; }
        .user-info i { margin-right: 6px; }
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg ftco_navbar navbar-dark" id="ftco-navbar">
    <div class="container">
        <a class="navbar-brand" href="UHome.php">
            <img src="assets/images/logo_white.png" alt="logo">
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav">
            <span class="fa fa-bars"></span> Menu
        </button>

        <div class="collapse navbar-collapse" id="ftco-nav">
            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item"><a href="UHome.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="User_Aboutus.php" class="nav-link">About</a></li>
                <li class="nav-item"><a href="User_Pet.php" class="nav-link">Pets</a></li>
                <li class="nav-item"><a href="User_Breed.php" class="nav-link">Breeds</a></li>
                <li class="nav-item"><a href="User_Adoption.php" class="nav-link">Adoption</a></li>
                <li class="nav-item"><a href="User_Product.php" class="nav-link">Products</a></li>
                <li class="nav-item"><a href="User_Blog.php" class="nav-link">Blog</a></li>
                <li class="nav-item"><a href="User_Contact.php" class="nav-link">Contact</a></li>

                <li class="nav-item user-info">
                    <i class="fa fa-user-circle"></i> <?= htmlspecialchars($username) ?>
                </li>
                <li class="nav-item">
                    <?php if ($loggedin): ?>
                        <a href="logout.php" class="nav-link">Log Out</a>
                    <?php else: ?>
                        <a href="login.php" class="nav-link">Log In</a>
                    <?php endif; ?>
                </li>
                <li class="nav-item">
                    <a href="cart.php" class="nav-link" title="Shopping Cart">
                        <i class="fa fa-shopping-cart"></i>
                        <span class="sr-only">Shopping Cart</span>
                        <?php if ($cart_count > 0): ?>
                            <span class="badge badge-light ml-1"><?= $cart_count ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
