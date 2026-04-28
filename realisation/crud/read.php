<?php
require_once '../db.php';
require_once '../functions.php';

$recipes=getAllRecipes($pdo);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>gestion des recettes v2</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="recipes">
        <h2>Liste des recetttes </h2>
        <a href="create.php" class="btn btn-add">
            ➕ Ajouter une nouvelle recette
        </a>
        <br><br>
        <table border="1">
                <tr>
                   <th>Image</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Temps</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($recipes as $recipe): ?>
                    <tr>
                        <td>
                   <img src="images/<?php echo $recipe['image']; ?>" alt="img">
                    </td>                       
                      <td><?php echo htmlspecialchars($recipe['name']); ?></td>
                        
                        <td><?php echo htmlspecialchars($recipe['categorie_name']); ?></td>
                        
                        <td><?php echo htmlspecialchars($recipe['prep_time']); ?> min</td>
                        
                        <td><a href="update.php?id=<?php echo $recipe['id']; ?>">✏️Modifier</a> | 
                            <a href="delete.php?id=<?php echo $recipe['id']; ?>">🗑️Supprimer</a>
                </td>
                    </tr>
                <?php endforeach; ?>
        </table>
    </div>
</body>
</html>