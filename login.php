<?php
// login.php
require 'conn.php';
session_start();
if (isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle login logic here
    $email = $_POST['email'];
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, password FROM student WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashedPassword);
        $stmt->fetch();
        if (password_verify($password, $hashedPassword)) {
            $_SESSION['id'] = $id;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found with that email.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="styles/login_style.css">
</head>
<body>
  <div class="container">
    <form method="POST">
      <h2>Login</h2>
      <div class="form-group">
        <label>Email</label>
        <input type="email" placeholder="Enter your email" name="email" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" placeholder="Enter your password" name="password" required>
      </div>
      <button type="submit" class="btn">Login</button>
      <div class="switch-link">
        Don’t have an account? <a href="register.php">Register</a>
      </div>
    </form>
  </div>
</body>
</html>
