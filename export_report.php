<?php
include 'db_connect.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=equipment_report.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "Serial No.\tItem Name\tModel\tBrand\tStatus\tOffice\tCost\tDate\n";

$query = mysqli_query($conn, "SELECT * FROM equipment ORDER BY acquisition_date DESC");

while ($row = mysqli_fetch_assoc($query)) {
    echo "{$row['serial_no']}\t";
    echo "{$row['item_name']}\t";
    echo "{$row['model']}\t";
    echo "{$row['brand']}\t";
    echo "{$row['status']}\t";
    echo "{$row['office']}\t";
    echo "{$row['acquisition_cost']}\t";
    echo date('d/m/Y', strtotime($row['acquisition_date'])) . "\n";
}
?>
