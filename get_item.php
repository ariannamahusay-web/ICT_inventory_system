<?php
include 'db_connect.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM equipment WHERE id = $id");
echo json_encode($result->fetch_assoc());
?>
