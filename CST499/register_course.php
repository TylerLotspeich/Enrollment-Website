<!-- Save this as register_courses.php -->
<?php
require 'db.php';
$db = new DB();
session_start();
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $course_id = $_POST['course_id'];
  $stmt = $db->conn->prepare("INSERT INTO registrations (user_id, course_id) VALUES (?, ?)");
  $stmt->bind_param("ii", $user_id, $course_id);
  $stmt->execute();
  echo "Course registered!";
}
?>

<form method="POST">
  <select name="course_id">
    <?php
    $result = $db->conn->query("SELECT * FROM courses");
    while ($row = $result->fetch_assoc()) {
      echo "<option value='{$row['course_id']}'>{$row['course_name']} ({$row['course_code']})</option>";
    }
    ?>
  </select>
  <button type="submit">Register</button>
</form>
