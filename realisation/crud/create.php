<?php
require_once '../db.php';
require_once '../functions.php';
$categories = getAllCategories($pdo);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $prep_time = $_POST['prep_time'];
    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];
    $destination = "images/" . $imageName;

    if (move_uploaded_file($imageTmp, $destination)) {

    if (addRecipes($pdo, $name, $imageName, $category, $prep_time)) {
        header('Location: ../index.php');
        exit();
    } else {
        echo "Erreur lors de l'ajout de la recette.";
    }
}}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Recette</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h2>➕ Ajouter une nouvelle recette</h2>

        <form action="" method="POST" enctype="multipart/form-data">
            
            <p>
                <label>Nom de la recette :</label><br>
                <input type="text" name="name" required placeholder="Ex: Couscous">
            </p>

            <p>
                <label>Temps de préparation (min) :</label><br>
                <input type="number" name="prep_time" required placeholder="Ex: 45">
            </p>

            <p>
                <label>Catégorie :</label><br>
                <select name="category" required>
                    <option value="">-- Sélectionner --</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </p>

            <p>
                <label>Image de la recette :</label><br>
                <input type="file" name="image" accept="image/*" required>
            </p>

            <button type="submit">Enregistrer la recette</button>
            <a href="read.php">Retour à la liste</a>
        </form>
    </div>
</body>
</html>