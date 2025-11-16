<!-- Save this as login_action.php -->
<?php
require 'db.php';
$db = new DB();

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $db->conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
  $user = $result->fetch_assoc();
  if (password_verify($password, $user['password'])) {
    session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
	$_SESSION['role'] = $user['role']; 

    header("Location: dashboard.php");
    exit;
  } else {
    echo "Invalid password.";
  }
} else {
  echo "User not found.";
}
?>
