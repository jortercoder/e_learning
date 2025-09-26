<?php
session_start();
include "conn.php";

// ✅ Ensure user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['id'];

// ✅ Fetch enrolled courses
$sql = "SELECT c.id, c.course_name, c.description 
              FROM enrollments e 
              JOIN courses c ON e.course_id = c.id 
              WHERE e.student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Enrolled Courses</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      margin: 0;
      background: #f4f6f9;
    }

    nav {
      background: #007bff;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
    }
    nav .logo {
      font-size: 22px;
      font-weight: bold;
    }
    nav ul {
      list-style: none;
      display: flex;
      margin: 0;
      padding: 0;
    }
    nav ul li {
      margin-left: 20px;
    }
    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: 500;
    }
    nav ul li a:hover {
      text-decoration: underline;
    }
    .container {
      max-width: 900px;
      margin: 30px auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }
    .course {
      border: 1px solid #ddd;
      padding: 15px;
      margin-bottom: 15px;
      border-radius: 6px;
      transition: 0.3s;
    }
    .course:hover {
      background: #f9f9f9;
    }
    .course h3 {
      margin: 0;
      color: #2980b9;
    }
    .course p {
      margin: 5px 0 0;
      color: #555;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav>
    <div class="logo">E-Learning Platform</div>
    <ul>
      <li><a href="dashboard.php">Home</a></li>
      <li><a href="courses.php">Courses</a></li>
      <li><a href="my_courses.php"> My Courses </a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>

<div class="container">
  <h2>My Enrolled Courses</h2>

  <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
          <div class="course">
            <h3><?= htmlspecialchars($row['course_name']); ?></h3>
            <p><?= htmlspecialchars($row['description']); ?></p>
            <div style="margin-top: 12px; display: flex; gap: 15px;">
              <a href="view_course.php?id=<?= urlencode($row['id']); ?>" style="background: #007bff; color: #fff; padding: 8px 18px; border-radius: 5px; text-decoration: none; font-weight: 500; transition: background 0.2s;">View Course</a>
              <button style="background: #ffc107; color: #222; border: none; padding: 8px 18px; border-radius: 5px; font-weight: 500; cursor: pointer; transition: background 0.2s;">Rate ⭐</button>
            </div>
          </div>
      <?php endwhile; ?>
  <?php else: ?>
      <div style="text-align:center; color:#888; margin-top:40px;">
        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" alt="No Courses" width="90" style="opacity:0.6; margin-bottom:15px;">
        <p style="font-size:1.1em;">You have not enrolled in any courses yet.</p>
        <a href="courses.php" style="background: #28a745; color: #fff; padding: 10px 22px; border-radius: 5px; text-decoration: none; font-weight: 500;">Browse Courses</a>
      </div>
  <?php endif; ?>
</div>
    <footer>
    <div style="text-align:center; padding:20px; color:#777;">
      &copy; 2024 E-Learning Platform. All rights reserved.
    </footer>
</body>
</html>
