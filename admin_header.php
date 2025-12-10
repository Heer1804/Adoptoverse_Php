<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoptoverse | Admin Panel</title>
<link rel="icon" href="assets/images/logo_white.png">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Remix Icons -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body, html {
      height: 100%;
    }

    .navbar-custom {
      background-color: #004225; /* dark green */
    }

    .sidebar {
      min-height: 100vh;
      background-color: #004225;
      padding-top: 10px;
    }

    .sidebar .nav-link {
      color: #f2f0e6;
      padding: 10px 20px;
    }

    .sidebar .nav-link:hover {
      background: rgba(255,255,255,0.1);
      border-radius: 4px;
    }

    .logo-img {
      width: 140px;
    }

    .footer {
      background: #1a4504;
      color: #F2F0E6;
      font-size: 14px;
      border-top: 3px solid #b9d39eff;
    }

    .footer a {
      color: #D9D3C3;
    }

    .footer a:hover {
      color: #fff;
    }

    main.flex-grow-1 {
      min-height: calc(100vh - 70px - 60px);
    }

    
  </style>
</head>
<body class="d-flex flex-column">

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-2 col-lg-2 d-md-block sidebar collapse">
      <div class="text-center mb-3">
        <a href="admin_home.php">
          <img src="assets/images/logo_white.png" alt="logo" class="logo-img mt-1">
        </a>
      </div>
    <ul class="nav flex-column px-2 mt-3">
  <li class="nav-item"><a class="nav-link" href="admin_home.php"><i class="ri-dashboard-2-line me-2"></i>Dashboard</a></li>
  <li class="nav-item"><a class="nav-link" href="pet.php"><i class="fa-solid fa-list me-2"></i>Pets</a></li>
  <li class="nav-item"><a class="nav-link" href="breed.php"><i class="fa-solid fa-paw me-2"></i>Breeds</a></li>
  <li class="nav-item"><a class="nav-link" href="adoption.php"><i class="fa-solid fa-heart me-2"></i>Adoption</a></li>
  <li class="nav-item"><a class="nav-link" href="product.php"><i class="fa-solid fa-bone me-2"></i>Products</a></li>
  <li class="nav-item"><a class="nav-link" href="order.php"><i class="fa-solid fa-box me-2"></i>Orders</a></li>
  <li class="nav-item"><a class="nav-link" href="blog.php"><i class="fa-solid fa-newspaper me-2"></i>Blogs</a></li>
  <li class="nav-item"><a class="nav-link" href="user.php"><i class="fa-solid fa-users me-2"></i>Users</a></li>
  <li class="nav-item"><a class="nav-link" href="login.php"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a></li>
</ul>

    </nav>

    <div class="col-md-10 ms-sm-auto px-0 d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-3" style="height:70px;">

        <form action="search.php" method="GET" class="d-flex ms-auto me-3">
  <div  class="input-group">
    <span class="input-group-text bg-white border-end-0">
      <i class="ri-search-line"></i>
    </span>
    <input class="form-control border-start-0" type="search" name="q" placeholder="Search..." aria-label="Search" required>
  </div>
</form>

      <li class="nav-item dropdown">
  <a class="nav-link text-white m-2 fs-5" href="#" id="socialDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Social Links">
    <i class="ri-links-line"></i>
  </a>
  <ul class="dropdown-menu dropdown-menu-end list-unstyled mt-3" aria-labelledby="socialDropdown">
    <li><a class="dropdown-item" href="https://in.linkedin.com/" target="_blank"><i class="ri-linkedin-box-fill me-2"></i>LinkedIn</a></li>
    <li><a class="dropdown-item" href="https://github.com/" target="_blank"><i class="ri-github-fill me-2"></i>GitHub</a></li>
    <li><a class="dropdown-item" href="https://twitter.com/" target="_blank"><i class="ri-twitter-fill me-2"></i>Twitter</a></li>
  </ul>
</li>


        <!-- Fullscreen -->
        <a class="nav-link text-white m-2 fs-5" href="javascript:void(0);" onclick="toggleFullScreen()" title="Fullscreen">
          <i class="ri-fullscreen-fill"></i>
        </a>

        <!-- User Dropdown -->
        <ul class="navbar-nav mb-2 mb-lg-0 ">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" role="button" data-bs-toggle="dropdown">
              <img src="images/admin.jpg" alt="profile" width="35" height="35" class="rounded-circle me-2">
              <span>Admin</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end mt-3">
              <li><a class="dropdown-item" href="#"><i class="ri-account-circle-fill me-2"></i>Profile</a></li>
              <li><a class="dropdown-item" href="#"><i class="ri-message-2-line me-2"></i>Messages</a></li>
              <li><a class="dropdown-item" href="#"><i class="ri-calendar-check-line me-2"></i>Taskboard</a></li>
              <li><a class="dropdown-item" href="#"><i class="ri-settings-4-line me-2"></i>Settings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#"><i class="ri-logout-box-r-line me-2"></i>Logout</a></li>
            </ul>
          </li>
        </ul>
      </nav>

      <!-- Page Content -->
      <main class="px-md-4 py-4 flex-grow-1">
