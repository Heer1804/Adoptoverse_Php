<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'connect.php';

$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : "UHome.php";

if (isset($_POST['btnsubmit'])) {
    $uname = $_POST['uname'];
    $pass = $_POST['pass'];

    if ($uname === "admin" && $pass === "admin") {
        $_SESSION['admin'] = true;
        header("Location: admin_home.php");
        exit;
    } else {
        $query = "SELECT * FROM tbl_user WHERE username='$uname' AND password='$pass'";
        $result = mysqli_query($con, $query);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username'];

            header("Location: $redirect");
            exit;
        } else {
            echo "<script>alert('Invalid username or password');</script>";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Adoptoverse</title>
  <link rel="stylesheet" href="assets/css/login.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body>
<div class="container">
  <div class="box text-center">
    <img src="https://cdn-icons-png.flaticon.com/512/616/616408.png" alt="Pet Logo" class="logo" />
    <h3 class="text-success">Welcome Back to Adoptoverse</h3>
    <p class="mb-4">Log in to continue your journey of finding a new best friend 🐾</p>

    <form method="post">
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
        <input type="text" name="uname" class="form-control" placeholder="Username" required />
      </div>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
        <input type="password" name="pass" id="password" class="form-control" placeholder="Password" required />
        <button class="btn" type="button" onclick="togglePassword()">
          <i class="fa-regular fa-eye" id="toggleIcon"></i>
        </button>
      </div>
      <div class="d-grid mb-2">
        <button type="submit" name="btnsubmit" class="btn btn-success">Login</button>
      </div>
      Don't have an account? <a href="register.php" class="link">Register Now</a>
    </form>
  </div>
</div>

<script>
function togglePassword() {
  const pwd = document.getElementById("password");
  const icon = document.getElementById("toggleIcon");
  if (pwd.type === "password") {
    pwd.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    pwd.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
}
</script>
</body>
</html>
