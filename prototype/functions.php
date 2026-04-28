<?php
require_once 'db.php';

function getAllproducts($pdo){
    $sql="SELECT * FROM products ";
    $stmt=$pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function addProducts($pdo , $name , $price , $quantity){
    $sql="INSERT INTO products(name , price , quantity ) VALUES(? , ? , ?)";
    $stmt=$pdo->prepare($sql);
    return $stmt->execute([$name , $price , $quantity]);
}
function getProductsId($pdo , $id){
    $sql="SELECT * FROM products WHERE id=?";
    $stmt=$pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function deleteProducts($pdo , $id){
    $sql="DELETE FROM products WHERE id=?";
    $stmt=$pdo->prepare($sql);
   return $stmt->execute([$id]);
}
function editProducts($pdo , $name , $price , $quantity , $id){
    $sql="UPDATE products SET name=? , price=? , quantity=? WHERE id=? ";
    $stmt=$pdo->prepare($sql);
    return $stmt->execute([$name , $price , $quantity , $id]);
}
?>