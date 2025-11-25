<?php
include 'db_connect.php';

$id = $_POST['id'];
$serial = $_POST['serial_no'];
$name = $_POST['item_name'];
$model = $_POST['model'];
$brand = $_POST['brand'];
$office = $_POST['office'];
$status = $_POST['status'];
$cost = $_POST['acquisition_cost'];
$date = $_POST['acquisition_date'];

$sql = "UPDATE equipment SET 
  serial_no='$serial',
  item_name='$name',
  model='$model',
  brand='$brand',
  office='$office',
  status='$status',
  acquisition_cost='$cost',
  acquisition_date='$date'
  WHERE id=$id";

$conn->query($sql);
$conn->close();
?>
