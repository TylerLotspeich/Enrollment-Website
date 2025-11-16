<!-- Save this as add_course.php -->
<?php
require 'db.php';
$db = new DB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['course_name'];
  $code = $_POST['course_code'];
  $instructor = $_POST['instructor'];
  $credits = $_POST['credits'];

  $stmt = $db->conn->prepare("INSERT INTO courses (course_name, course_code, instructor, credits) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("sssi", $name, $code, $instructor, $credits);
  $stmt->execute();

  echo "Course added!";
}
?>

<form method="POST">
  <input type="text" name="course_name" placeholder="Course Name" required>
  <input type="text" name="course_code" placeholder="Course Code" required>
  <input type="text" name="instructor" placeholder="Instructor" required>
  <input type="number" name="credits" placeholder="Credits" required>
  <button type="submit">Add Course</button>
</form>
