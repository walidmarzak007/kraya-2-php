
<?php
require_once __DIR__ . '/../config/db.php';

$pdo = db();

$errors = [];

$vehicules = $pdo->query(
    "SELECT vehicule_id, marque, modele, immatriculation
     FROM vehicules
     ORDER BY marque"
)->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicule_id = filter_input(INPUT_POST, 'vehicule_id', FILTER_VALIDATE_INT);
    $type_entretien = trim($_POST['type_entretien'] ?? '');
    $date_prevue = $_POST['date_prevue'] ?? '';
    $date_realisation = $_POST['date_realisation'] ?? '';
    $cout_centimes = filter_input(INPUT_POST, 'cout_centimes', FILTER_VALIDATE_INT);

    if (!$vehicule_id) {
        $errors[] = "Please select a vehicle.";
    }

    if ($type_entretien === '' || strlen($type_entretien) > 100) {
        $errors[] = "Maintenance type is required (maximum 100 characters).";
    }

    if (!$date_prevue || !strtotime($date_prevue)) {
        $errors[] = "Please enter a valid planned date.";
    }

    if ($date_realisation !== '' && !strtotime($date_realisation)) {
        $errors[] = "Please enter a valid completion date.";
    }

    if ($date_realisation !== '' && $date_prevue && strtotime($date_realisation) < strtotime($date_prevue)) {
        $errors[] = "Completion date cannot be before the planned date.";
    }

    if ($cout_centimes === false || $cout_centimes < 0) {
        $errors[] = "Cost must be a positive number or zero.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            "INSERT INTO entretiens
             (vehicule_id, type_entretien, date_prevue, date_realisation, cout_centimes)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $vehicule_id,
            $type_entretien,
            $date_prevue,
            $date_realisation !== '' ? $date_realisation : null,
            $cout_centimes
        ]);

        redirect('index.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Maintenance</title>
</head>
<body>

<h1>Add Maintenance</h1>

<?php if ($errors): ?>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">

    <label>Vehicle:</label>
    <select name="vehicule_id" required>
        <option value="">Select a vehicle</option>
        <?php foreach ($vehicules as $vehicule): ?>
            <option value="<?= e($vehicule['vehicule_id']) ?>">
                <?= e($vehicule['marque'] . ' ' . $vehicule['modele'] . ' - ' . $vehicule['immatriculation']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label>Maintenance type:</label>
    <input type="text" name="type_entretien" maxlength="100" required>

    <br><br>

    <label>Planned date:</label>
    <input type="date" name="date_prevue" required>

    <br><br>

    <label>Completion date (optional):</label>
    <input type="date" name="date_realisation">

    <br><br>

    <label>Cost (centimes):</label>
    <input type="number" name="cout_centimes" min="0" value="0" required>

    <br><br>

    <button type="submit">Save maintenance</button>

</form>

<br>

<a href="index.php">Back to maintenance list</a>

</body>
</html>
