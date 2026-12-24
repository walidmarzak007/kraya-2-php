
<?php
require_once "../config/db.php";

try {
    $pdo = db();

    $stmt = $pdo->prepare("SELECT * FROM clients ORDER BY client_id DESC");
    $stmt->execute();

    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Something went wrong. Please try again later.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clients - Kraya</title>
</head>
<body>

    <h1>Clients</h1>

    <a href="create.php">Add a client</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Ville</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($clients as $client): ?>
        <tr>
            <td><?= e($client['client_id']) ?></td>
            <td><?= e($client['nom']) ?></td>
            <td><?= e($client['prenom']) ?></td>
            <td><?= e($client['telephone']) ?></td>
            <td><?= e($client['email'] ?? '') ?></td>
            <td><?= e($client['ville'] ?? '') ?></td>
            <td>
                <a href="edit.php?id=<?= e($client['client_id']) ?>">Edit</a>
                |
                <a href="delete.php?id=<?= e($client['client_id']) ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</body>
</html>
