<?php
include 'db_connect.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $serial_no = $_POST['serial_no'];
    $item_name = $_POST['item_name'];
    $model = $_POST['model'];
    $brand = $_POST['brand'];
    $office = $_POST['office'];
    $status = $_POST['status'];
    $acquisition_cost = $_POST['acquisition_cost'];
    $acquisition_date = $_POST['acquisition_date'];

    // ✅ Handle "Other" item
    if ($item_name === 'OTHER' && !empty($_POST['other_item_name'])) {
        $item_name = $_POST['other_item_name'];
    }

    $sql = "INSERT INTO equipment (serial_no, item_name, model, brand, office, status, acquisition_cost, acquisition_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $serial_no, $item_name, $model, $brand, $office, $status, $acquisition_cost, $acquisition_date);


    if ($stmt->execute()) {
        echo "<script>
                alert('✅ Item added successfully!');
                window.location.href = 'equipment.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error adding item: " . $conn->error . "');
                window.history.back();
              </script>";
    }

    $stmt->close();
    $conn->close();
}
?>
