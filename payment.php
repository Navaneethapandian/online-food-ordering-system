<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['total'])) {
    header("Location: view_cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_date = date('Y-m-d H:i:s');

// Insert order
$conn->query("INSERT INTO orders (user_id, order_date) VALUES ($user_id, '$order_date')");
$order_id = $conn->insert_id;

// Insert order items
$cart_items = $conn->query("SELECT * FROM cart WHERE user_id = $user_id");
while ($item = $cart_items->fetch_assoc()) {
    $conn->query("INSERT INTO order_items (order_id, menu_item_id, quantity) 
                  VALUES ($order_id, {$item['item_id']}, {$item['quantity']})");
}

// Clear cart
$conn->query("DELETE FROM cart WHERE user_id = $user_id");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Payment Success</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class='form-container'>
    <h2>✅ Payment Successful!</h2>
    <p>Your order (ID: <?= $order_id ?>) has been placed successfully.</p>
    <p>Thank you for your order! 🍽️</p>
    <a href='dashboard.php'><button>Back to Dashboard</button></a>
  </div>
</body>
</html>
