<?php
session_start();
include 'db.php';
$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM orders WHERE user_id=$user_id ORDER BY order_date DESC");

echo "<div class='form-container'><h2>Your Orders</h2>";
while ($order = $result->fetch_assoc()) {
  echo "<div class='card'>";
  echo "<h4>Order #{$order['id']} - {$order['order_date']} - Status: {$order['status']}</h4>";

  $items = $conn->query("SELECT m.name, oi.quantity FROM order_items oi
                         JOIN menu_items m ON oi.menu_item_id = m.id
                         WHERE oi.order_id = {$order['id']}");
  while ($item = $items->fetch_assoc()) {
    echo "<p>- {$item['name']} x {$item['quantity']}</p>";
  }

  echo "</div>";
}
echo "</div>";
?>
