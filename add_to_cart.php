<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT c.id, m.name, c.quantity, m.price 
          FROM cart c 
          JOIN menu_items m ON c.item_id = m.id 
          WHERE c.user_id = $user_id";
$result = $conn->query($query);

echo "<div class='form-container'>";
echo "<h2>Your Cart</h2>";
echo "<table border='1' cellpadding='10'><tr><th>Item</th><th>Qty</th><th>Price</th></tr>";

$total = 0;
while ($row = $result->fetch_assoc()) {
    $line_total = $row['quantity'] * $row['price'];
    $total += $line_total;
    echo "<tr>";
    echo "<td>{$row['name']}</td>";
    echo "<td>{$row['quantity']}</td>";
    echo "<td>₹{$line_total}</td>";
    echo "</tr>";
}
echo "</table>";

echo "<h3>Total Amount: ₹$total</h3>";

if ($total > 0) {
    echo "<form method='POST' action='payment.php'>";
    echo "<input type='hidden' name='total' value='$total'>";
    echo "<button type='submit'>💳 Pay Now</button>";
    echo "</form>";
}

echo "</div>";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$item_id = $_POST['item_id'];
$qty = $_POST['qty'] ?? 1;

$check = $conn->query("SELECT * FROM cart WHERE user_id=$user_id AND item_id=$item_id");
if ($check->num_rows > 0) {
    $conn->query("UPDATE cart SET quantity = quantity + $qty WHERE user_id=$user_id AND item_id=$item_id");
} else {
    $conn->query("INSERT INTO cart (user_id, item_id, quantity) VALUES ($user_id, $item_id, $qty)");
}

header("Location: view_cart.php");
?>
