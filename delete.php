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
    <title>Delete</title>
</head>

<body>
    <div>
        <img src="<?php echo $data['image_url']; ?>" width="250" height="250" alt="<?php echo $data['product_name']; ?>"><br>
        <p><?php echo $data['product_name']; ?></p>
        <p><?php echo $data['product_detail']; ?></p>
        <p><?php echo $data['price']; ?></p>
    </div>
    <form action="actions/delete_product.php" method="post">
        <input type="hidden" value="<?php echo $data['id']; ?>" name="id">
        <input type="submit" value="Delete" onclick="return confirm('are you sure delete?')">
        <a href="index.php">cancel</a>
    </form>
</body>

</html>