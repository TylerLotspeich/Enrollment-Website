<!-- Save this as delete_course.php -->
<?php
require 'db.php';
$db = new DB();
session_start();
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $course_id = $_POST['course_id'];
  $stmt = $db->conn->prepare("DELETE FROM registrations WHERE user_id = ? AND course_id = ?");
  $stmt->bind_param("ii", $user_id, $course_id);
  $stmt->execute();
  echo "Course removed.";
}
?>

<form method="POST">
  <select name="course_id">
    <?php
    $result = $db->conn->query("SELECT c.course_id, c.course_name, c.course_code
                                FROM registrations r
                                JOIN courses c ON r.course_id = c.course_id
                                WHERE r.user_id = $user_id");
    while ($row = $result->fetch_assoc()) {
      echo "<option value='{$row['course_id']}'>{$row['course_name']} ({$row['course_code']})</option>";
    }
    ?>
  </select>
  <button type="submit">Delete</button>
</form>
