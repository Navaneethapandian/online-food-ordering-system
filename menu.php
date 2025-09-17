<?php
session_start();
include 'db.php';

if (!isset($_GET['res_id'])) {
    echo "<div class='form-container error'>Restaurant not selected!</div>";
    exit();
}
$res_id = $_GET['res_id'];
$items = $conn->query("SELECT * FROM menu_items WHERE restaurant_id = $res_id");


echo "<div class='form-container'>";
echo "<h2>Menu</h2>";

while ($row = $items->fetch_assoc()) {
    echo "<div class='card'>";
    echo "<h3>{$row['name']} - ₹{$row['price']}</h3>";
    echo "<p>{$row['description']}</p>";
    echo "<form method='POST' action='add_to_cart.php'>";
    echo "<input type='hidden' name='item_id' value='{$row['id']}'>";
    echo "<input type='number' name='qty' value='1' min='1'>";
    echo "<button type='submit'>Add to Cart</button>";
    echo "</form>";
    echo "</div>";
}

echo "</div>";
?>
<div class="card-grid">
<?php while($row = $result->fetch_assoc()): ?>
  <div class="card">
    <h3><?= $row['name'] ?></h3>
    <p><?= $row['address'] ?></p>
    <a href="menu.php?res_id=<?= $row['id'] ?>"><button>View Menu</button></a>
  </div>
<?php endwhile; ?>
</div>
