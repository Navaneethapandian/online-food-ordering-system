<?php
session_start();
include 'db.php';
$user_id = $_SESSION['user_id'];
$order_date = date('Y-m-d H:i:s');

$conn->query("INSERT INTO orders (user_id, order_date) VALUES ($user_id, '$order_date')");
$order_id = $conn->insert_id;

$cart_items = $conn->query("SELECT * FROM cart WHERE user_id=$user_id");
while ($row = $cart_items->fetch_assoc()) {
    $conn->query("INSERT INTO order_items (order_id, menu_item_id, quantity) 
                  VALUES ($order_id, {$row['item_id']}, {$row['quantity']})");
}
$conn->query("DELETE FROM cart WHERE user_id=$user_id");

header("Location: track_order.php");
?>

