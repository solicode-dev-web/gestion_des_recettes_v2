<?php
require_once 'functions.php';
$allProducts=getAllproducts($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>productsGestion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   <div class="allproducts" >
      <a href="add.php">Add product</a>
    <?php foreach($allProducts as $product) : ?>
        <div class="productcard">
            <h3><?= $product['name'] ?> <br></h3>
            <p><?=  $product['price'] ?> DH <br></p>
            <p><?=  $product['quantity'] ?><br> </p>
            <div class="links">
                <a href="delete.php?id=<?= $product['id'] ?>">Delete product</a>
                <a href="edit.php?id=<?= $product['id'] ?>">edit product</a> 
            </div>
        </div>
       <?php endforeach ; ?>
   </div>
</body>
</html>