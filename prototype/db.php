<?php
$dsn="mysql:host=localhost;dbname=shop_db";
$username="root";
$password="Timouu2008";

try{
    $pdo=new PDO($dsn , $username , $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE , PDO::FETCH_ASSOC);
}
catch(PDOException $e){
    echo "ERREUR DE CONNEXION : ".$e->getMessage();
}
?>