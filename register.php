<?php
session_start();
include 'connect.php';

if (isset($_POST['btnsubmit'])) {
    $uname = trim($_POST['txtuname']);
    $email = trim($_POST['txtemail']);
    $pass = $_POST['txtpass'];
    $cpass = $_POST['txtcpass'];
    $mob = trim($_POST['txtmobileno']);

    $tmp_name = $_FILES['txtpic']['tmp_name'];
    $filename = basename($_FILES['txtpic']['name']);
    $target_dir = "images/" . $filename;

    $errors = [];

    // Validation
    if (empty($uname)) $errors[] = "Username is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (strlen($pass) < 6) $errors[] = "Password must be at least 6 characters";
    if ($pass !== $cpass) $errors[] = "Passwords do not match";
    if (!preg_match('/^[0-9]{10}$/', $mob)) $errors[] = "Mobile number must be 10 digits";

    if (!empty($tmp_name)) {
        $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($_FILES['txtpic']['type'], $allowed)) {
            $errors[] = "Only JPG, JPEG & PNG files allowed";
        }
    } else {
        $errors[] = "Profile picture is required";
    }

    if (empty($errors)) {
        if ($con) {
            move_uploaded_file($tmp_name, $target_dir);

            // ⚠️ Storing plain password (not secure, but per your request)
            $stmt = $con->prepare("INSERT INTO tbl_user (username, email_id, mobile_no, profile, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $uname, $email, $mob, $target_dir, $pass);

            if ($stmt->execute()) {
                // ✅ Auto-login after registration
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $uname;
                $_SESSION['user_id'] = $con->insert_id;

                // Redirect logic
                if (strtolower($uname) === "admin") {
                    header("Location: admin_home.php");
                } else {
                    header("Location: UHome.php");
                }
                exit;
            } else {
                echo "<script>alert('Failed to insert data');</script>";
            }
        } else {
            echo "<script>alert('Database connection failed');</script>";
        }
    } else {
        $error_msg = implode("\\n", $errors);
        echo "<script>alert('Validation Error:\\n$error_msg');</script>";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register Page</title>
<link rel="stylesheet" href="assets/css/login.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<div class="container">
  <div class="box text-center">
    <h3 class="mb-4 text-success">Register to Adoptoverse</h3>
    <p class="mb-4" style="font-size: 0.95rem;">Start your journey now!! 🐾</p>

    <form action="" method="post" enctype="multipart/form-data">
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
        <input type="text" name="txtuname" class="form-control" placeholder="Username" required />
      </div>

      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
        <input type="password" name="txtpass" class="form-control" placeholder="Password" required />
      </div>

      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
        <input type="password" name="txtcpass" class="form-control" placeholder="Confirm Password" required />
      </div>

      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
        <input type="email" name="txtemail" class="form-control" placeholder="Email" required />
      </div>

      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fa-solid fa-image"></i></span>
        <input type="file" name="txtpic" class="form-control" />
      </div>

      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
        <input type="number" name="txtmobileno" class="form-control" placeholder="Mobile No" required />
      </div>

      <div class="d-grid gap-2">
        <button class="btn btn-outline-dark" name="btnsubmit" type="submit">Register</button>
      </div>
    </form>

    <div class="my-3">
      <i class="fab fa-facebook icon"></i>
      <i class="fab fa-instagram icon"></i>
      <i class="fab fa-whatsapp icon"></i>
    </div>

    <div>
      Have an account?
      <a href="login.php" class="link">Log In Now</a>
    </div>
  </div>
</div>
</body>
</html>
