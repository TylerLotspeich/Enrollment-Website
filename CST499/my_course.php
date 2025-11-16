<!-- Save this as my_courses.php -->
<?php
require 'db.php';
$db = new DB();
session_start();
$user_id = $_SESSION['user_id'];

$query = "SELECT c.course_name, c.course_code, c.instructor, c.credits
          FROM registrations r
          JOIN courses c ON r.course_id = c.course_id
          WHERE r.user_id = ?";
$stmt = $db->conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>My Courses</h2><ul>";
while ($row = $result->fetch_assoc()) {
  echo "<li>{$row['course_name']} ({$row['course_code']}) - {$row['instructor']}</li>";
}
echo "</ul>";
?>
