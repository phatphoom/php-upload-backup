<?php
require "./config/db.php";
$sql = "select * from products";
$stmt = $conn->prepare($sql);
$stmt->execute();

$result = $stmt->get_result();
$data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

$stmt->close();
