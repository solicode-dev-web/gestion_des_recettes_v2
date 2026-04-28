<?php
require_once 'db.php';

function getAllRecipes($pdo){
    $sql="SELECT r.* , c.name as categorie_name FROM recipes r
         INNER JOIN categories c ON r.category_id=c.id";
    $stmt=$pdo->query($sql);
    return $stmt->fetchAll();
}
function addRecipes($pdo , $name , $image , $category , $tempPrep ){
 $sql="INSERT INTO recipes(name , image , category_id , prep_time )
       VALUES(:name , :image , :categoryId , :prep_time)";
    $stmt=$pdo->prepare($sql);
    return $stmt->execute(['name'=>$name , 
    'image'=>$image , 
    'categoryId'=>$category , 
    'prep_time'=>$tempPrep]);
}
function deleteRecipes($pdo , $id){
    $sql="DELETE FROM recipes WHERE id=:id";
    $stmt=$pdo->prepare($sql);
    return $stmt->execute(['id'=>$id]);
}
function recipesId($pdo , $id){
    $sql="SELECT * FROM recipes WHERE id=:id";
    $stmt=$pdo->prepare($sql);
    $stmt->execute(['id'=>$id]);
    return $stmt->fetch();
}
function updateRecipes($pdo , $name , $image , $category , $tempPrep , $id){
    $sql="UPDATE recipes SET name=:name , 
    image=:image , 
    category_id=:categoryId , 
    prep_time=:prep_time     WHERE id=:id";
    $stmt=$pdo->prepare($sql);
    return $stmt->execute(['name'=>$name , 
    'image'=>$image , 
    'categoryId'=>$category , 
    'prep_time'=>$tempPrep , 
    'id'=>$id]);
}
function getAllCategories($pdo) {
    $sql = "SELECT * FROM categories";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}
