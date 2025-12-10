<?php
session_start();
include 'connect.php';

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get adoption pet details
if (isset($_GET['aid'])) {
    $aid = intval($_GET['aid']);
    $query = "SELECT * FROM tbl_adoption WHERE aid = $aid";
    $result = mysqli_query($con, $query);

    if (!$result || mysqli_num_rows($result) == 0) {
        die("Invalid adoption ID.");
    }
    $pet = mysqli_fetch_assoc($result);
} else {
    die("No adoption ID provided.");
}

// Handle form submission
if (isset($_POST['btnSubmit'])) {
    $fullname = mysqli_real_escape_string($con, $_POST['fullname']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $message = mysqli_real_escape_string($con, $_POST['message']);

    $insert = "INSERT INTO tbl_adoption_request 
               (aid, fullname, email, phone, address, message, status, request_date)
               VALUES 
               ('$aid', '$fullname', '$email', '$phone', '$address', '$message', 'Pending', NOW())";

    if (mysqli_query($con, $insert)) {
        echo "<script>alert('Adoption request submitted successfully!'); window.location='UHome.php';</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<?php include 'UHeader.php'; ?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <img src="<?php echo $pet['apic']; ?>" class="img-fluid rounded" alt="<?php echo $pet['aname']; ?>">
        </div>
        <div class="col-md-6">
            <h2>Adopt <?php echo $pet['aname']; ?></h2>
            <p><?php echo $pet['adesc']; ?></p>
            <p><strong>Age:</strong> <?php echo $pet['age']; ?> years</p>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="fullname" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control"></textarea>
                </div>
                <button type="submit" name="btnSubmit" class="btn btn-success mb-3">Submit Adoption Request</button>
            </form>
        </div>
    </div>
</div>
