<?php
require_once '../db.php';
require_once '../functions.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    $id = $_GET['id'];

    if (deleteRecipes($pdo, $id)) {
        header('Location: read.php');
        exit();
    } else {
        echo "Erreur : Impossible de supprimer la recette.";
    }

}