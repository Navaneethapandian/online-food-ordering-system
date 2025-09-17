<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$check = $conn->query("SELECT * FROM users WHERE email='$email'");
if ($check->num_rows > 0) {
    echo "<div class='form-container error'>Email already registered!</div>";
} else {
    $sql = "INSERT INTO users (name, email, phone, password)
            VALUES ('$name', '$email', '$phone', '$password')";
    if ($conn->query($sql)) {
        header("Location: login.php");
    } else {
        echo "<div class='form-container error'>Registration failed!</div>";
    }
}
?>
