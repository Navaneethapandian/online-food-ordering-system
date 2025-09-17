<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>User Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="form-container">
    <h2>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h2>
    <p>Choose an action below:</p>

    <div style="margin-top: 30px; display: flex; flex-direction: column; gap: 15px;">
      <a href="restaurants.php"><button>🍴 Browse Restaurants</button></a>
      <a href="view_cart.php"><button>🛒 View Cart</button></a>
      <a href="track_order.php"><button>📦 Track Orders</button></a>
      <a href="logout.php"><button style="background: #ff4757;">🚪 Logout</button></a>
    </div>
  </div>

</body>
</html>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>