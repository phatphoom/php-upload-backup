<?php
session_start();
require "actions/get_product.php";


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <h2 class="text-2xl">Admin Page</h2>
    <a href="create.php" class="px-4 py-2 rounded border bg-blue-600 hover:bg-blue-500 text-white">Add Product</a>

    <div class="px-2">
        <?php if (!empty($_SESSION['success'])): ?>
            <p id="flash"><?= $_SESSION['success'] ?></p>
            <?php unset($_SESSION['success']); ?>

        <?php endif ?>
        <?php if (!empty($_SESSION['error'])): ?>
            <ul class="text-red-500 list-disc  list-inside" id="flash">
                <?php foreach ($_SESSION['error'] as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach ?>
            </ul>
            <?php unset($_SESSION['error']); ?>
        <?php endif ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>id</th>
                <th>image</th>
                <th>name</th>
                <th>detail</th>
                <th>price</th>
                <th>action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td><?php echo $row['id'] ?></td>
                    <td><img src="<?php echo $row['image_url'] ?>" alt="" width="250" height="250"></td>
                    <td><?php echo $row['product_name'] ?></td>
                    <td><?php echo $row['product_detail'] ?></td>
                    <td><?php echo $row['price'] ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id'] ?>">edit</a>
                        <a href="delete.php?id=<?php echo $row['id'] ?>">delete</a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
    <script>
        setTimeout(() => {
            document.getElementById("flash").remove();
        }, 3000);
    </script>

</body>

</html>