
<?php
require_once "../config/db.php";

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        SELECT
            p.paiement_id,
            p.reservation_id,
            p.date_paiement,
            p.montant_centimes,
            p.mode,
            c.nom,
            c.prenom
        FROM paiements p
        INNER JOIN reservations r ON p.reservation_id = r.reservation_id
        INNER JOIN clients c ON r.client_id = c.client_id
        ORDER BY p.paiement_id DESC
    ");

    $stmt->execute();
    $paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Something went wrong. Please try again later.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments - Kraya</title>
</head>
<body>

<h1>Payments</h1>

<a href="create.php">Add a payment</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Reservation</th>
        <th>Client</th>
        <th>Payment date</th>
        <th>Amount (DH)</th>
        <th>Payment method</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($paiements as $paiement): ?>
        <tr>
            <td><?= e($paiement["paiement_id"]) ?></td>
            <td><?= e($paiement["reservation_id"]) ?></td>
            <td><?= e($paiement["nom"] . " " . $paiement["prenom"]) ?></td>
            <td><?= e($paiement["date_paiement"]) ?></td>
            <td><?= e(number_format($paiement["montant_centimes"] / 100, 2)) ?></td>

            <td>
                <?= e([
                    'especes' => 'Cash',
                    'carte' => 'Card',
                    'virement' => 'Bank transfer'
                ][$paiement["mode"]] ?? $paiement["mode"]) ?>
            </td>

            <td>
                <a href="delete.php?id=<?= e($paiement["paiement_id"]) ?>"
                   onclick="return confirm('Are you sure you want to delete this payment?')">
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
