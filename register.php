<?php
// register.php
require 'conn.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle registration logic here
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Handle file upload
    $passport = $_FILES['passport'];
    $upload_dir = "uploads/";
    if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
    $filename = time() . "_" . basename($passport["name"]);
    $upload_path = $upload_dir . $filename;

    if (move_uploaded_file($passport["tmp_name"], $upload_path)) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO student (name, email, passport, password)
        VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $upload_path, $hashedPassword); 
        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Failed to upload passport photo.";
    }
}   
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="styles/login_style.css">
</head>
<body>
  <div class="container">
    <form method="POST" enctype="multipart/form-data">
      <h2>Register</h2>
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" placeholder="Enter your name" name="name" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" placeholder="Enter your email" name="email" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" placeholder="Create a password" name="password" required>
      </div>
      <div class="form-group">
        <label>upload passport</label>
        <input type="file" name="passport" required>
      </div>
      <button type="submit" class="btn">Register</button>
      <div class="switch-link">
        Already have an account? <a href="login.php">Login</a>
      </div>
    </form>
  </div>
</body>
</html>
