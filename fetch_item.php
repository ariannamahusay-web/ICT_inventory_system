<?php
include 'db_connect.php';
$serial_no = $_GET['serial_no'] ?? '';

$response = ['success' => false];

if ($serial_no) {
    $query = mysqli_query($conn, "SELECT * FROM add_equipment WHERE serial_no='$serial_no' LIMIT 1");
    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        $response = [
            'success' => true,
            'item_name' => $row['item_name']
        ];
    }
}

echo json_encode($response);
?>
