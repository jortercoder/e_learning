<?php
session_start();
include "conn.php";

// 🔒 Protect page
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['id'];  // this is coming from your student table
$message = "";

// Check if course_id is passed
if (isset($_GET['course_id'])) {
    $course_id = intval($_GET['course_id']);

    // ✅ Check if already enrolled
    $check = $conn->prepare("SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?");
    $check->bind_param("ii", $student_id, $course_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "⚠️ You are already enrolled in this course.";
    } else {
        // ✅ Insert enrollment
        $stmt = $conn->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $student_id, $course_id);

        if ($stmt->execute()) {
            $message = "✅ Successfully enrolled in the course!";
        } else {
            $message = "❌ Error enrolling. Please try again.";
        }
    }
} else {
    $message = "⚠️ No course selected. Please go back to Courses.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Enroll in Course</title>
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
      max-width: 700px;
      margin: 50px auto;
      padding: 20px;
    }

    .message-box {
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      text-align: center;
      font-size: 18px;
    }

    .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 15px;
      background: #007bff;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      transition: 0.3s;
    }
    .btn:hover {
      background: #0056b3;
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

  <!-- Enroll Message -->
  <div class="container">
    <div class="message-box">
      <p><?php echo $message; ?></p>
      <a href="courses.php" class="btn">🔙 Back to Courses</a>
      <a href="dashboard.php" class="btn">🏠 Dashboard</a>
    </div>
  </div>
</body>
</html>
