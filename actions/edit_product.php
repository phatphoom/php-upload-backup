<?php
session_start();
require "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $detail = $_POST['detail'];
    $image = $_POST['current_image'];
    $error = [];


    if (trim($name) === '') {
        $errors[] = 'Name is required';
    }
    if (trim($detail) === '') {
        $errors[] = 'Detail is required';
    }
    if ($price === null || trim($price) === '') {
        $errors[] = 'Price is required';
    } elseif (!is_numeric($price)) {
        $errors[] = 'Price must be a number';
    }
    // if ($_POST['image_url'] === '' && (!isset($_FILES['image_upload']) || $_FILES['image_upload']['error'] === UPLOAD_ERR_NO_FILE)) {
    //     $errors[] = 'Image is required';
    // }
    if (!empty($_POST['image_url'])) {
        $image = $_POST['image_url'];
    } else if (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] === UPLOAD_ERR_OK) {
        // get file array
        $file = $_FILES['image_upload'];
        // get extension file .png .jpg;
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        // get directory where upload image
        $upload_dir = __DIR__ . "/../upload/images/";
        // new name file
        $new_name = uniqid("image_", true) . "." . $ext;
        // create final name and directory
        $final_dir = $upload_dir . $new_name;
        $image_dir = "upload/images/" . $new_name;
        // นำไฟล์  temp ไปอยู่ final_dir 
        // ย้าย tmp_name -> new fianl directory 
        if (move_uploaded_file($file['tmp_name'], $final_dir)) {
            // return เป็น final dir เพื่อเก็บ db เป็น path ในการเรียกใช้อีกทีด้วย
            $image = $image_dir;
        }
    }

    if ($errors) {
        $_SESSION['error'] = $errors;
        header("Location: ../index.php");
        exit;
    }

    // sql command
    $sql = "update products set product_name = ?,product_detail = ?,price = ?,image_url = ? where id = ?";
    // ใช้ sql 
    $stmt = $conn->prepare($sql);
    // ป้องกัน sql injection
    $stmt->bind_param("ssdsi", $name, $detail, $price, $image, $id);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Update Successfully";
        header("Location: ../index.php");
        exit;
    } else {
        $_SESSION['error'] = "Failed Update";
        header("Location: ../index.php");
        exit;
    }
}
