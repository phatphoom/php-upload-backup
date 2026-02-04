<?php
session_start();
require "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $detail = $_POST['detail'];
    $image = null;
    $errors = [];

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


    if (!empty($_POST['image_url'])) {
        $image = $_POST['image_url'];
    } else if (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] === UPLOAD_ERR_OK) {
        // get file array
        $file = $_FILES['image_upload'];
        // get extension file .png .jpg;
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        // check file type
        $allowed = array('png', 'jpg');
        if (!in_array($ext, $allowed)) {
            $_SESSION['error'] = ['File type not allowed'];
            header("Location: ../index.php");
            exit;
        }
        $max_size = 500 * 1024; // 500kb
        if ($file['size'] > $max_size) {
            $_SESSION['error'] = ['File too large (max 500KB)'];
            header("Location: ../index.php");
            exit;
        }
        // get directory where upload image
        $upload_dir =  __DIR__ . '/../uploads/product_images/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        // new name file
        $new_name = uniqid("image_", true) . "." . $ext;
        // create final name and directory
        $final_dir = $upload_dir . $new_name;
        // นำไฟล์  temp ไปอยู่ final_dir 
        // ย้าย tmp_name -> new fianl directory 
        if (move_uploaded_file($file['tmp_name'], $final_dir)) {
            // return เป็น final dir เพื่อเก็บ db เป็น path ในการเรียกใช้อีกทีด้วย
            $image = 'uploads/product_images/' . $new_name;;
        }
    }
    // if ($image === null) {
    //     $errors[] = 'Image is required';
    // }
    if ($errors) {
        $_SESSION['error'] = $errors;
        header("Location: ../index.php");
        exit;
    }
    // sql command
    $sql = "insert into products (product_name,product_detail,price,image_url) values (?,?,?,?)";
    // ใช้ sql 
    $stmt = $conn->prepare($sql);
    // ป้องกัน sql injection
    $stmt->bind_param("ssds", $name, $detail, $price, $image);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Insert Successfully";
        header("Location: ../index.php");
        exit;
    } else {
        $_SESSION['error'] = "Failed Insert";
        header("Location: ../index.php");
        exit;
    }
}
