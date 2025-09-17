<!DOCTYPE html>
<html>
<head>
  <title>User Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="form-container">
    <h2>Login to Your Food Account</h2>

    <form method="POST" action="login_action.php">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit"  href=" dashboard.php">Login</button>
      <p>Don't have an account? <a href="register.php">Create one</a></p>
    </form>
  </div>

</body>
</html>
