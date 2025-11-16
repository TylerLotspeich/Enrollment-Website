<!-- Save this as dashboard.php -->
<?php
session_start();
session_destroy();
header("Location: index.php");
exit;
?>
