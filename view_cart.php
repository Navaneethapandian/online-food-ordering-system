<?php
session_start();
include 'db.php';

// Check if user is logged in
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

echo "<!DOCTYPE html>
<html>
<head>
  <title>Your Cart</title>
  <link rel='stylesheet' href='style.css'>
  <style>
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    th, td {
      padding: 12px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }
    .form-container {
      max-width: 800px;
      margin: 30px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 12px rgba(0,0,0,0.1);
    }
    button {
      padding: 12px 24px;
      font-size: 16px;
      border: none;
      background: #6c5ce7;
      color: white;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background: #4834d4;
    }
  </style>
</head>
<body>
  <div class='form-container'>
    <h2>🛒 Your Cart</h2>";

$total = 0;

if ($result->num_rows > 0) {
    echo "<table>
            <tr>
              <th>Item</th>
              <th>Qty</th>
              <th>Unit Price</th>
              <th>Subtotal</th>
            </tr>";
    
    while ($row = $result->fetch_assoc()) {
        $subtotal = $row['quantity'] * $row['price'];
        $total += $subtotal;
        echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['quantity']}</td>
                <td>₹{$row['price']}</td>
                <td>₹{$subtotal}</td>
              </tr>";
    }

    echo "</table>";
    echo "<h3>Total Amount: ₹$total</h3>";

    // Payment form
    echo "<form method='POST' action='payment.php'>
            <input type='hidden' name='total' value='$total'>
            <button type='submit'>💳 Pay Now</button>
          </form>";

} else {
    echo "<p>Your cart is empty.</p>";
}

echo "<br><a href='restaurants.php'><button>🍴 Add More Items</button></a>";
echo "</div></body></html>";
?>
