<!-- Save this as db.php -->
<?php
require_once'db.php';
$db = new DB();

class DB {
  private $host = "localhost";
  private $user = "root";
  private $pass = "";
  private $dbname = "student_enrollment";
  public $conn;

  public function __construct() {
    $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
    if ($this->conn->connect_error) {
      die("Connection failed: " . $this->conn->connect_error);
    }
  }
}
?>
