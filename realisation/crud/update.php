<?php
require_once '../db.php';
require_once '../functions.php';

$id = $_GET['id'];

$recipe = recipesId($pdo, $id); 
$categories = getAllCategories($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $prep_time = $_POST['prep_time'];
    
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $image);
    } else {
        $image = $recipe['image'];
    }

    if (updateRecipes($pdo, $name, $image, $category, $prep_time, $id)) {
        header('Location: read.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la Recette</title>
</head>
<body>
    <h2>✏️ Modifier la recette</h2>

    <form action="" method="POST" enctype="multipart/form-data">
        <p>
            <label>Nom :</label><br>
            <input type="text" name="name" value="<?= htmlspecialchars($recipe['name']) ?>" required>
        </p>

        <p>
            <label>Temps (min) :</label><br>
            <input type="number" name="prep_time" value="<?= $recipe['prep_time'] ?>" required>
        </p>

        <p>
            <label>Catégorie :</label><br>
            <select name="category" required>
                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $recipe['category_id']) ? 'selected' : '' ?>>
                        <?= $cat['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Image actuelle :</label><br>
            <img src="images/<?= $recipe['image'] ?>" width="100"><br>
            <small>Choisir une nouvelle image seulement si vous souhaitez la modifier</small><br>
            <input type="file" name="image" accept="image/*">
        </p>

        <button type="submit">Mettre à jour</button>
        <a href="read.php">Annuler</a>
    </form>
</body>
</html>