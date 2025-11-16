<!-- Save this as course_list.php -->
<?php
require 'db.php';
$db = new DB();

$result = $db->conn->query("SELECT * FROM courses");

echo "<h2>All Courses</h2><ul>";
while ($row = $result->fetch_assoc()) {
  echo "<li>{$row['course_name']} ({$row['course_code']}) - {$row['instructor']} | Credits: {$row['credits']}</li>";
}
echo "</ul>";
?>
