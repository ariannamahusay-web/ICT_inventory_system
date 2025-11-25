<?php
include 'db_connect.php';

$query = "SELECT * FROM equipment ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$data = [];
$no = 1;

while ($row = mysqli_fetch_assoc($result)) {
  $actions = "
    <div class='btn-group'>
      <button class='btn btn-sm btn-primary editBtn' data-id='{$row['id']}'>
        <i class='bi bi-pencil-square'></i> Edit
      </button>
      <button class='btn btn-sm btn-danger deleteBtn' data-id='{$row['id']}'>
        <i class='bi bi-trash'></i> Delete
      </button>
      <button class='btn btn-sm btn-warning transferBtn' data-id='{$row['id']}'>
        <i class='bi bi-arrow-left-right'></i> Transfer
      </button>
    </div>
  ";

  $data[] = [
    $no++,
    $row['serial_no'],
    $row['item_name'],
    $row['model'],
    $row['brand'],
    $row['status'],
    $row['office'],
    "₱" . number_format($row['acquisition_cost'], 2),
    $row['acquisition_date'],
    $actions
  ];
}

echo json_encode(['data' => $data]);
?>
