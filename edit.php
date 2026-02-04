<?php
require "./config/db.php";
$id = $_GET['id'];
$sql = "select * from products where id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>

<body>
    <form action="actions/edit_product.php" method="post" enctype="multipart/form-data">
        name<input type="text" name="name" value="<?php echo $data['product_name']; ?>"> <br>
        detail<input type="text" name="detail" value="<?php echo $data['product_detail']; ?>"> <br>
        price<input type="number" name="price" value="<?php echo $data['price']; ?>"> <br>
        current image <img src="<?php echo $data['image_url']; ?>" width="250" height="250" alt="<?php echo $data['product_name']; ?>"><br>
        image url<input type="text" name="image_url" placeholder="paste url here"> <br>
        <input type="hidden" value="<?php echo $data['image_url'] ?>" name="current_image">
        upload image<input type="file" name="image_upload">
        <input type="hidden" value="<?php echo $data['id']; ?>" name="id">
        <input type="submit" value="update">
        <a href="index.php">cancel</a>
    </form>
</body>

</html>