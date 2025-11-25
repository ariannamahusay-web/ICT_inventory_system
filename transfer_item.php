<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data safely
    $id = $_POST['id'];
    $new_office = $_POST['new_office'];

    // Prepare and execute update query
    $query = "UPDATE equipment SET office = ? WHERE id = ?";
    $stmt = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param("si", $new_office, $id);
        $stmt->execute();
        $stmt->close();

        // ✅ Redirect back with success message
        header("Location: equipment.php?transferred=1");
        exit;
    } else {
        // ❌ Handle query preparation error
        echo "Database Error: " . $conn->error;
    }
}
?>
