<?php
session_start();
include "conn.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Fetch courses
$sql = "SELECT * FROM courses";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Available Courses</title>
    <link rel="stylesheet" href="styles/course_style.css">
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

  <!-- Courses Content -->
  <div class="container">
    <h1>Available Courses</h1>
    <div class="note">
      Browse through the list of available courses below.  
      Click **Enroll Now** to register for a course.
    </div>

    <?php if ($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="course">
          <h2><?php echo $row['course_name']; ?></h2>
          <p><?php echo $row['description']; ?></p>
          <a href="enroll.php?course_id=<?php echo $row['id']; ?>" class="btn">✅ Enroll Now</a>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No courses available at the moment. Please check back later.</p>
    <?php endif; ?>
  </div>
  <footer style="text-align:center; padding:20px; color:#777;">
    &copy; 2024 E-Learning Platform. All rights reserved.
</body>
</html>
