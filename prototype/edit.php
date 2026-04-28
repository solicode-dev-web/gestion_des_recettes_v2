<?php
require_once 'functions.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    die("Error: No ID provided!");
}

$product = getProductsId($pdo, $id);

if (!$product) {
    die("Error: Product not found!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    
    if (editProducts($pdo, $name, $price, $quantity, $id)) {
        header('Location: index.php');
        exit();
    } else {
        echo "Failed to edit product.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="addProducts">
        <form method="POST">
            <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
            <input type="number" name="price" step="0.01" value="<?= $product['price'] ?>" required>
            <input type="number" name="quantity" value="<?= $product['quantity'] ?>" required>
            <button type="submit">Update Product</button>
        </form>
    </div>
</body>
</html>