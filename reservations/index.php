
<?php
require_once "../config/db.php";

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        SELECT
            r.reservation_id,
            c.nom,
            c.prenom,
            v.marque,
            v.modele,
            r.date_debut,
            r.date_fin,
            r.prix_jour_centimes,
            r.caution_centimes,
            r.statut
        FROM reservations r
        INNER JOIN clients c ON r.client_id = c.client_id
        INNER JOIN vehicules v ON r.vehicule_id = v.vehicule_id
        ORDER BY r.reservation_id DESC
    ");

    $stmt->execute();
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Something went wrong. Please try again later.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reservations - Kraya</title>
</head>
<body>

<h1>Reservations</h1>

<a href="create.php">Add a reservation</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Client</th>
        <th>Vehicle</th>
        <th>Start date</th>
        <th>End date</th>
        <th>Daily price (DH)</th>
        <th>Deposit (DH)</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($reservations as $reservation): ?>
        <tr>
            <td><?= e($reservation["reservation_id"]) ?></td>
            <td><?= e($reservation["nom"]) ?> <?= e($reservation["prenom"]) ?></td>
            <td><?= e($reservation["marque"]) ?> <?= e($reservation["modele"]) ?></td>
            <td><?= e($reservation["date_debut"]) ?></td>
            <td><?= e($reservation["date_fin"]) ?></td>
            <td><?= e(number_format($reservation["prix_jour_centimes"] / 100, 2)) ?></td>
            <td><?= e(number_format($reservation["caution_centimes"] / 100, 2)) ?></td>
            <td><?= e($reservation["statut"]) ?></td>

            <td>
                <a href="edit.php?id=<?= e($reservation["reservation_id"]) ?>">Edit</a>
                |
                <a href="delete.php?id=<?= e($reservation["reservation_id"]) ?>"
                   onclick="return confirm('Are you sure you want to delete this reservation?')">
                    Delete
                </a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<br>
<a href="../index.php">Home</a>

</body>
</html>
