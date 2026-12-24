<?php
require_once "../config/db.php";

try {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT * FROM vehicules ORDER BY vehicule_id DESC");
    $stmt->execute();
    $vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Something went wrong. Please try again later.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicles - Kraya</title>
</head>
<body>

<h1>Vehicles</h1>

<a href="create.php">Add a vehicle</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Immatriculation</th>
        <th>Marque</th>
        <th>Modèle</th>
        <th>Année</th>
        <th>Carburant</th>
        <th>Couleur</th>
        <th>Prix / jour (DH)</th>
        <th>Kilométrage</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($vehicules as $vehicule): ?>
        <tr>
            <td><?= e($vehicule["vehicule_id"]) ?></td>
            <td><?= e($vehicule["immatriculation"]) ?></td>
            <td><?= e($vehicule["marque"]) ?></td>
            <td><?= e($vehicule["modele"]) ?></td>
            <td><?= e($vehicule["annee"]) ?></td>
            <td><?= e($vehicule["carburant"]) ?></td>
            <td><?= e($vehicule["couleur"]) ?></td>
            <td><?= e(number_format($vehicule["prix_jour_centimes"] / 100, 2)) ?></td>
            <td><?= e($vehicule["kilometrage"]) ?> km</td>
            <td>
                <a href="edit.php?id=<?= e($vehicule["vehicule_id"]) ?>">Edit</a> |
                <a href="delete.php?id=<?= e($vehicule["vehicule_id"]) ?>">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="../clients/index.php">Go to clients</a>

</body>
</html>