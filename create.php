<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
</head>

<body>
    <form action="actions/add_product.php" method="post" enctype="multipart/form-data">
        name<input type="text" name="name" placeholder="product name" required> <br>
        detail<input type="text" name="detail" placeholder="product detail" required> <br>
        price<input type="number" name="price" placeholder="$9.99" required> <br>
        image url<input type="text" name="image_url" placeholder="paste url here"> <br>
        upload image<input type="file" name="image_upload">
        <input type="submit" value="submit">
        <a href="index.php">cancel</a>
    </form>
</body>

</html>