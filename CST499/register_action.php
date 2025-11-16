<!-- Save this as Register_action.php -->
<?php
require_once 'db.php';
$db = new DB();

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $db->conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $password);
$stmt->execute();

if ($stmt->affected_rows > 0) {
  echo "Registration successful!";
} else {
  echo "Error: " . $stmt->error;
}
?>
