<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'connect.php';

$username = $_SESSION['username'];
$esc_user = mysqli_real_escape_string($con, $username);

// ✅ Update order status for this user only
$query = "UPDATE tbl_order SET status=1 WHERE username='$esc_user' AND status=0";
$result = mysqli_query($con, $query);

if ($result) {
    // ✅ Fetch the latest order ID
    $orderRes = mysqli_query($con, "SELECT oid FROM tbl_order WHERE username='$esc_user' ORDER BY oid DESC LIMIT 1");
    $orderData = mysqli_fetch_assoc($orderRes);
    $orderId = $orderData ? $orderData['oid'] : "N/A";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Confirmed</title>
  <style>
    body {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .confirmation-container {
      text-align: center;
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.1);
      max-width: 500px;
      width: 90%;
    }

    /* ✅ Checkmark animation */
    .checkmark-container {
      width: 120px;
      height: 120px;
      margin: 0 auto 25px;
    }

    .checkmark-svg {
      width: 120px;
      height: 120px;
    }

    .checkmark-circle {
      fill: none;
      stroke: #4CAF50;
      stroke-width: 4;
      stroke-linecap: round;
      stroke-dasharray: 163.36; /* circumference of r=26 */
      stroke-dashoffset: 163.36;
      animation: drawCircle 1s ease-out forwards;
    }

    .checkmark-path {
      fill: none;
      stroke: #4CAF50;
      stroke-width: 5;
      stroke-linecap: round;
      stroke-linejoin: round;
      stroke-dasharray: 40;
      stroke-dashoffset: 40;
      animation: drawCheck 0.5s ease-out 1s forwards;
    }

    @keyframes drawCircle {
      to { stroke-dashoffset: 0; }
    }

    @keyframes drawCheck {
      to { stroke-dashoffset: 0; }
    }

    h1 {
      color: #2E7D32;
      margin-bottom: 15px;
      font-size: 2.2rem;
    }

    p {
      color: #555;
      margin-bottom: 25px;
      font-size: 1.1rem;
      line-height: 1.6;
    }

    .order-details {
      background: #f9f9f9;
      padding: 15px;
      border-radius: 10px;
      margin: 20px 0;
    }

    .order-id {
      font-weight: bold;
      color: #4CAF50;
    }

    .countdown {
      font-size: 1.2rem;
      color: #777;
      margin-top: 20px;
    }

    .countdown-number {
      display: inline-block;
      width: 30px;
      height: 30px;
      background: #4CAF50;
      color: white;
      border-radius: 50%;
      line-height: 30px;
      text-align: center;
      margin: 0 5px;
      animation: pulse 1s infinite;
    }

    @keyframes pulse {
      0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(76,175,80,0.4); }
      70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(76,175,80,0); }
      100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(76,175,80,0); }
    }

    .continue-shopping {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 25px;
      background: #4CAF50;
      color: white;
      text-decoration: none;
      border-radius: 50px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .continue-shopping:hover {
      background: #3e8e41;
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
  <div class="confirmation-container">
    <div class="checkmark-container">
      <svg class="checkmark-svg" viewBox="0 0 60 60">
        <circle class="checkmark-circle" cx="30" cy="30" r="26"/>
        <path class="checkmark-path" d="M18 30l8 8 16-16"/>
      </svg>
    </div>
    
    <h1>Order Confirmed!</h1>
    <p>Thank you for your purchase. Your order has been successfully processed.</p>
    
    <div class="order-details">
      <p>Order ID: <span class="order-id">#<?= $orderId ?></span></p>
      <p>Estimated delivery: <?= date('M j, Y', strtotime('+3 days')) ?></p>
    </div>
    
    <div class="countdown">
      Redirecting to home in <span class="countdown-number" id="countdown">5</span> seconds
    </div>
    
    <a href="UHome.php" class="continue-shopping">Continue Shopping</a>
  </div>

  <script>
    let countdown = 5;
    const countdownElement = document.getElementById('countdown');
    const countdownInterval = setInterval(() => {
      countdown--;
      countdownElement.textContent = countdown;
      if (countdown <= 0) {
        clearInterval(countdownInterval);
        window.location.href = 'UHome.php';
      }
    }, 1000);
  </script>
</body>
</html>
<?php
} else {
    echo "<script>alert('Error confirming order')</script>";
    header("location:cart.php");
}
?>
