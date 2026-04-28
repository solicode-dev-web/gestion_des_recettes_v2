<?php
require_once 'functions.php';
 if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=isset($_POST['name']) ? $_POST['name'] : "";
    $price=isset($_POST['price']) ? $_POST['price'] : "";
    $quantity=isset($_POST['quantity']) ? $_POST['quantity'] : "";
    if(!($name) || !($price>0) || !($quantity>0)){
echo "Please complete the correct form!!";
exit();
    }
$addProducts=addProducts($pdo , $name , $price , $quantity);
if($addProducts){
header('location:index.php');
}else{
echo "failed add products";
exit();
}
 }
 ?>
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>addProducts</title>
    <link rel="stylesheet" href="style.css">
 </head>
 <body>
    <div class="addProducts">
        <form method="POST">
        <input type="text" placeholder="name of products" name="name" required>
        <input type="number" placeholder="price of products" name="price" step="0.01" required>
        <input type="number" placeholder="quantity of products" name="quantity" required>
        <button type="submit" >Add</button>
        </form>
    </div>
 </body>
 </html>