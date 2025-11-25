<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $query = "DELETE FROM equipment WHERE id = $id";

  if ($conn->query($query)) {
    header("Location: inventory.php?deleted=1");
  } else {
    echo "Error deleting record: " . $conn->error;
  }
} else {
  echo "Invalid request.";
}

$conn->close();
?>
