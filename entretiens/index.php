
<?php
require_once __DIR__ . '/../config/db.php';

$pdo = db();

$sql = "
    SELECT
        entretiens.*,
        vehicules.marque,
        vehicules.modele,
        vehicules.immatriculation
    FROM entretiens
    INNER JOIN vehicules
        ON entretiens.vehicule_id = vehicules.vehicule_id
    ORDER BY entretiens.date_prevue DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$entretiens = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicle Maintenance</title>
</head>
<body>

<h1>Vehicle Maintenance</h1>

<a href="create.php">Add maintenance</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Vehicle</th>
        <th>Registration</th>
        <th>Maintenance type</th>
        <th>Planned date</th>
        <th>Completion date</th>
        <th>Cost (DH)</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($entretiens as $entretien): ?>
        <tr>
            <td><?= e($entretien['entretien_id']) ?></td>
            <td><?= e($entretien['marque'] . ' ' . $entretien['modele']) ?></td>
            <td><?= e($entretien['immatriculation']) ?></td>
            <td><?= e($entretien['type_entretien']) ?></td>
            <td><?= e($entretien['date_prevue']) ?></td>
            <td><?= e($entretien['date_realisation'] ?? 'Not completed') ?></td>
            <td><?= e(number_format($entretien['cout_centimes'] / 100, 2)) ?></td>
            <td>
            <a href="edit.php?id=<?= e($entretien['entretien_id']) ?>">Edit</a>
            |
            <a href="delete.php?id=<?= e($entretien['entretien_id']) ?>"
              onclick="return confirm('Are you sure you want to delete this maintenance record?')">
             Delete
            </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
