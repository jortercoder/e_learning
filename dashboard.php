<?php
session_start();
include "conn.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['id'];

// ✅ Fetch student info from session or DB
if (isset($_SESSION['name']) && isset($_SESSION['email'])) {
    $student_name = $_SESSION['name'];
    $student_email = $_SESSION['email'];
} else {
    $stmt = $conn->prepare("SELECT name, email FROM student WHERE id = ?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $stmt->bind_result($name, $email);
    if ($stmt->fetch()) {
        $student_name = $name;
        $student_email = $email;
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
    } else {
        $student_name = 'Student';
        $student_email = 'Not available';
    }
    $stmt->close();
}

// ✅ Handle passport / photo
$default_photo = "uploads/user.jpg";
$photo_url = $default_photo;

$stmt_photo = $conn->prepare("SELECT passport FROM student WHERE id = ?");
$stmt_photo->bind_param("i", $student_id);
$stmt_photo->execute();
$stmt_photo->bind_result($photo);
if ($stmt_photo->fetch() && !empty($photo)) {
    if (file_exists("uploads/" . $photo)) {
        $photo_url = "uploads/" . htmlspecialchars($photo);
    }
}
$stmt_photo->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="styles/dash_style.css">
</head>
<body>
  <!-- Navigation -->
  <nav>
    <div class="logo">E-Learning Platform</div>
    <ul>
      <li><a href="dashboard.php">Home</a></li>
      <li><a href="courses.php">Courses</a></li>
      <li><a href="my_courses.php">My Courses</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>

  <!-- Content -->
  <div class="container">

    <div class="profile" style="margin-bottom:20px; text-align:center;">
      <img src="<?php echo $photo_url; ?>" alt="Profile Picture" 
           style="border-radius:50%; width:120px; height:120px; object-fit:cover; border:3px solid #2980b9;">
      <h1>Welcome, <?php echo htmlspecialchars($student_name); ?> 👋</h1>
      <p>Email: <strong><?php echo htmlspecialchars($student_email); ?></strong></p>
    </div>

    <div class="card">
      <h2>About Your Dashboard</h2>
      <p>
        This is your personal learning dashboard.<br>
        From here, you can explore available courses, enroll in new ones, and continue your learning journey.<br>
        Use the navigation menu above to move around different sections of the platform.
      </p>
      <div class="note">
        <strong>Note 1:</strong> 🚀 New courses are added regularly! Check the 
        <a href="courses.php" style="color:#007bff;text-decoration:underline;">Courses</a> page often to discover fresh content.
      </div>
      <div class="note" style="margin-top:10px;">
        <strong>Note 2:</strong> 📅 Stay updated! Your enrolled courses are always under the 
        <a href="my_courses.php" style="color:#007bff;text-decoration:underline;">My Courses</a> page.
      </div>
    </div>

    <div class="courses-enrol card">
      <h2>Your Enrolled Courses</h2>
      <?php
      // ✅ Correct query
      $sql = "SELECT c.course_name, c.description 
              FROM enrollments e 
              JOIN courses c ON e.course_id = c.id 
              WHERE e.student_id = ?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("i", $student_id);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result && $result->num_rows > 0) {
        echo '<ul style="padding-left:20px; text-align:left;">';
        while ($row = $result->fetch_assoc()) {
          echo '<li><strong>' . htmlspecialchars($row['course_name']) . '</strong>: ' 
               . htmlspecialchars($row['description']) . '</li>';
        }
        echo '</ul>';
      } else {
        echo '<p>No courses enrolled yet.</p>';
      }
      $stmt->close();
      ?>
    </div>

    <div class="card">
      <h2>Quick Actions</h2>
      <p>Get started quickly with the options below:</p>
      <a href="courses.php" class="btn">📚 View Courses</a>
      <a href="enroll.php" class="btn">✅ Enroll in a Course</a>
    </div>
  </div>

  <footer style="text-align:center; padding:20px; color:#777; font-size:14px;">
    &copy; <?php echo date("Y"); ?> E-Learning Platform. All rights reserved.
  </footer>
</body>
</html>
