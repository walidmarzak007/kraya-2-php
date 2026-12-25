
<?php
require_once "../config/db.php";

try {
    $pdo = db();

    // Get the search value
    $search = trim($_GET['search'] ?? '');

    // Search clients
    if ($search !== '') {
        $stmt = $pdo->prepare("
            SELECT * FROM clients
            WHERE nom LIKE ?
               OR prenom LIKE ?
               OR telephone LIKE ?
            ORDER BY client_id DESC
        ");

        $term = "%$search%";
        $stmt->execute([$term, $term, $term]);

    } else {
        $stmt = $pdo->prepare(
            "SELECT * FROM clients ORDER BY client_id DESC"
        );

        $stmt->execute();
    }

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

    <h2>Search Clients</h2>

    <form method="GET">
        <input
            type="text"
            name="search"
            placeholder="Search by name or telephone"
            value="<?= e($search) ?>"
        >

        <button type="submit">Search</button>

        <a href="index.php">Reset</a>
    </form>

    <br>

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

        <?php if (count($clients) === 0): ?>
        <tr>
            <td colspan="7">No clients found.</td>
        </tr>
        <?php endif; ?>

    </table>

</body>
</html>
