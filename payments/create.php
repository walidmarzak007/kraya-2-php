
<?php
require_once "../config/db.php";

$pdo = db();
$errors = [];

$stmt = $pdo->prepare("
    SELECT
        r.reservation_id,
        r.date_debut,
        r.date_fin,
        r.prix_jour_centimes,
        c.nom,
        c.prenom,
        COALESCE(SUM(p.montant_centimes), 0) AS total_paid
    FROM reservations r
    INNER JOIN clients c ON r.client_id = c.client_id
    LEFT JOIN paiements p ON r.reservation_id = p.reservation_id
    GROUP BY
        r.reservation_id,
        r.date_debut,
        r.date_fin,
        r.prix_jour_centimes,
        c.nom,
        c.prenom
    ORDER BY r.reservation_id DESC
");

$stmt->execute();
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $reservation_id = filter_input(INPUT_POST, 'reservation_id', FILTER_VALIDATE_INT);
    $montant = filter_input(INPUT_POST, 'montant_centimes', FILTER_VALIDATE_INT);
    $date_paiement = $_POST['date_paiement'] ?? '';
    $mode = $_POST['mode'] ?? '';

    if (!$reservation_id) {
        $errors[] = "Please select a reservation.";
    }

    if ($montant === false || $montant === null || $montant <= 0) {
        $errors[] = "Amount must be greater than zero.";
    }

    if (!$date_paiement || !strtotime($date_paiement)) {
        $errors[] = "Please enter a valid payment date.";
    }

    if (!in_array($mode, ['especes', 'carte', 'virement'], true)) {
        $errors[] = "Invalid payment method.";
    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            SELECT
                r.prix_jour_centimes,
                DATEDIFF(r.date_fin, r.date_debut) AS nombre_jours,
                COALESCE(SUM(p.montant_centimes), 0) AS total_paid
            FROM reservations r
            LEFT JOIN paiements p ON r.reservation_id = p.reservation_id
            WHERE r.reservation_id = ?
            GROUP BY r.reservation_id
        ");

        $stmt->execute([$reservation_id]);
        $details = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$details) {
            $errors[] = "Reservation not found.";
        } else {

            $total_due = $details['prix_jour_centimes'] * $details['nombre_jours'];
            $remaining = $total_due - $details['total_paid'];

            if ($montant > $remaining) {
                $errors[] = "Payment exceeds the remaining amount.";
            }
        }
    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            INSERT INTO paiements
            (reservation_id, date_paiement, montant_centimes, mode)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $reservation_id,
            $date_paiement,
            $montant,
            $mode
        ]);

        redirect('index.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Payment - Kraya</title>
</head>
<body>

<h1>Add a Payment</h1>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="POST">

    <label>Reservation</label>
    <select name="reservation_id" required>
        <option value="">Select a reservation</option>

        <?php foreach ($reservations as $reservation): ?>
            <?php
                $total_due = $reservation['prix_jour_centimes'] *
                    ((strtotime($reservation['date_fin']) - strtotime($reservation['date_debut'])) / 86400);

                $remaining = $total_due - $reservation['total_paid'];
            ?>

            <option value="<?= e($reservation['reservation_id']) ?>"
                <?= (string)($reservation_id ?? '') === (string)$reservation['reservation_id'] ? 'selected' : '' ?>>
                <?= e("Reservation #" . $reservation['reservation_id']) ?>
                - <?= e($reservation['nom'] . " " . $reservation['prenom']) ?>
                - Remaining: <?= e(number_format($remaining / 100, 2)) ?> DH
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label>Payment date</label>
    <input type="date" name="date_paiement"
        value="<?= e($date_paiement ?? date('Y-m-d')) ?>" required>

    <br><br>

    <label>Amount (centimes)</label>
    <input type="number" name="montant_centimes"
        min="1" value="<?= e($montant ?? '') ?>" required>

    <br><br>

    <label>Payment method</label>
    <select name="mode" required>
        <option value="">Select a method</option>
        <option value="especes">Cash</option>
        <option value="carte">Card</option>
        <option value="virement">Bank transfer</option>
    </select>

    <br><br>

    <button type="submit">Save Payment</button>

</form>

<br>
<a href="index.php">Back to payments</a>

</body>
</html>
