
<?php
require_once __DIR__ . '/../config/db.php';

$pdo = db();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid reservation ID.");
}

$stmt = $pdo->prepare("SELECT * FROM reservations WHERE reservation_id = ?");
$stmt->execute([$id]);
$reservation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reservation) {
    exit("Reservation not found.");
}

$clients = $pdo->query("SELECT client_id, nom, prenom FROM clients ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$vehicules = $pdo->query("SELECT vehicule_id, marque, modele, immatriculation FROM vehicules ORDER BY marque")->fetchAll(PDO::FETCH_ASSOC);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id = filter_input(INPUT_POST, 'client_id', FILTER_VALIDATE_INT);
    $vehicule_id = filter_input(INPUT_POST, 'vehicule_id', FILTER_VALIDATE_INT);
    $date_debut = $_POST['date_debut'] ?? '';
    $date_fin = $_POST['date_fin'] ?? '';
    $prix = filter_input(INPUT_POST, 'prix_jour_centimes', FILTER_VALIDATE_INT);
    $caution = filter_input(INPUT_POST, 'caution_centimes', FILTER_VALIDATE_INT);
    $statut = $_POST['statut'] ?? '';

    $statuts = ['en_attente', 'confirmee', 'en_cours', 'terminee', 'annulee'];

    if (!$client_id) $errors[] = "Please select a client.";
    if (!$vehicule_id) $errors[] = "Please select a vehicle.";
    if (!$date_debut || !$date_fin || $date_fin < $date_debut) {
        $errors[] = "End date must be after or equal to start date.";
    }
    if ($prix === false || $prix < 20000 || $prix > 80000) {
        $errors[] = "Daily price must be between 20000 and 80000 centimes.";
    }
    if ($caution === false || $caution < 0 || $caution > 500000) {
        $errors[] = "Deposit must be between 0 and 500000 centimes.";
    }
    if (!in_array($statut, $statuts, true)) {
        $errors[] = "Invalid reservation status.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET client_id = ?, vehicule_id = ?, date_debut = ?,
                 date_fin = ?, prix_jour_centimes = ?,
                 caution_centimes = ?, statut = ?
             WHERE reservation_id = ?"
        );

        $stmt->execute([
            $client_id,
            $vehicule_id,
            $date_debut,
            $date_fin,
            $prix,
            $caution,
            $statut,
            $id
        ]);

        redirect('index.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Reservation</title>
</head>
<body>

<h1>Edit Reservation #<?= e($id) ?></h1>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="POST">

    <label>Client</label>
    <select name="client_id" required>
        <?php foreach ($clients as $client): ?>
            <option value="<?= e($client['client_id']) ?>"
                <?= $client['client_id'] == ($client_id ?? $reservation['client_id']) ? 'selected' : '' ?>>
                <?= e($client['nom'] . ' ' . $client['prenom']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Vehicle</label>
    <select name="vehicule_id" required>
        <?php foreach ($vehicules as $vehicule): ?>
            <option value="<?= e($vehicule['vehicule_id']) ?>"
                <?= $vehicule['vehicule_id'] == ($vehicule_id ?? $reservation['vehicule_id']) ? 'selected' : '' ?>>
                <?= e($vehicule['marque'] . ' ' . $vehicule['modele'] . ' - ' . $vehicule['immatriculation']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Start date</label>
    <input type="date" name="date_debut"
        value="<?= e($date_debut ?? $reservation['date_debut']) ?>" required>
    <br><br>

    <label>End date</label>
    <input type="date" name="date_fin"
        value="<?= e($date_fin ?? $reservation['date_fin']) ?>" required>
    <br><br>

    <label>Daily price (centimes)</label>
    <input type="number" name="prix_jour_centimes" min="20000" max="80000"
        value="<?= e($prix ?? $reservation['prix_jour_centimes']) ?>" required>
    <br><br>

    <label>Deposit (centimes)</label>
    <input type="number" name="caution_centimes" min="0" max="500000"
        value="<?= e($caution ?? $reservation['caution_centimes']) ?>" required>
    <br><br>

    <label>Status</label>
    <select name="statut" required>
        <?php foreach (['en_attente', 'confirmee', 'en_cours', 'terminee', 'annulee'] as $status): ?>
            <option value="<?= e($status) ?>"
                <?= $status === ($statut ?? $reservation['statut']) ? 'selected' : '' ?>>
                <?= e($status) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <button type="submit">Save Changes</button>
</form>

<p><a href="index.php">Back to reservations</a></p>

</body>
</html>
