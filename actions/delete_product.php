<?php
session_start();
require "../config/db.php";

$id = $_POST['id'];

$sql = "delete from products where id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    $_SESSION['success'] = "Delete Successfully";
    header("Location: ../index.php");
    exit;
} else {
    $_SESSION['error'] = "Failed Delete";
    header("Location: ../index.php");
    exit;
}
