<!-- Save this as dashboard.php -->
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Dashboard | Student Enrollment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <?php include 'navbar.php'; ?>
  <div class="container mt-5">
    <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
    <p>Use the links below to manage your courses:</p>
    <a href="register_course.php" class="btn btn-success">Register for Courses</a>
    <a href="my_course.php" class="btn btn-info">View My Courses</a>
    <a href="delete_course.php" class="btn btn-danger">Drop a Course</a>

    <?php if ($_SESSION['role'] === 'admin'): ?>
      <hr>
      <h4>Admin Tools</h4>
      <a href="add_course.php" class="btn btn-warning">Add New Course</a>
      <a href="course_list.php" class="btn btn-dark">View All Courses</a>
    <?php endif; ?>

    <a href="logout.php" class="btn btn-secondary mt-3">Logout</a>
  </div>
</body>
</html>
