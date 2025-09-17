<!DOCTYPE html>
<html>
<head>
  <title>Restaurants</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-container">
    <h2>Select a Restaurant</h2>

<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM restaurants");

echo "<div class='form-container'>";
echo "<div style='max-height: 500px; overflow-y: auto;'>"; 

while ($row = $result->fetch_assoc()) {
    echo "<div class='card'>";
    echo "<h3>{$row['name']}</h3>";
    echo "<p>{$row['address']}</p>";
    echo "<a href='menu.php?res_id={$row['id']}'><button>View Menu</button></a>";
    echo "</div>";
}

$result = $conn->query("SELECT * FROM restaurants");
echo "<div class='form-container'><h2>Choose a Restaurant</h2><div style='max-height: 500px; overflow-y: auto;'>";

while ($row = $result->fetch_assoc()) {
    echo "<div class='card'>";
    echo "<h3>{$row['name']}</h3>";
    echo "<p>{$row['address']}</p>";
    echo "<a href='menu.php?res_id={$row['id']}'><button>View Menu</button></a>";
    echo "</div>";
}
echo "</div></div>";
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
