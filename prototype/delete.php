<?php
require_once 'functions.php';
if($_SERVER['REQUEST_METHOD']=='GET'){
    if(isset($_GET['id'])){
    $id=$_GET['id'];
    }else{
        echo "NO ID provided!";
        exit();
    }
$deleteProduct=deleteProducts($pdo , $id);
if($deleteProduct){
    header('location:index.php');
}else{
    echo "failed to delete.";
}
}
?>