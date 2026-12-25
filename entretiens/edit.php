
<?php
require_once __DIR__ . '/../config/db.php';

$pdo = db();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid maintenance ID.");
}

$stmt = $pdo->prepare("SELECT * FROM entretiens WHERE entretien_id = ?");
$stmt->execute([$id]);
$entretien = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$entretien) {
    exit("Maintenance record not found.");
}

$vehicules = $pdo->query(
    "SELECT vehicule_id, marque, modele, immatriculation
     FROM vehicules
     ORDER BY marque"
)->fetchAll(PDO::FETCH_ASSOC);

$errors = [];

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
            "UPDATE entretiens
             SET vehicule_id = ?,
                 type_entretien = ?,
                 date_prevue = ?,
                 date_realisation = ?,
                 cout_centimes = ?
             WHERE entretien_id = ?"
        );

        $stmt->execute([
            $vehicule_id,
            $type_entretien,
            $date_prevue,
            $date_realisation !== '' ? $date_realisation : null,
            $cout_centimes,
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
    <title>Edit Maintenance</title>
</head>
<body>

<h1>Edit Maintenance</h1>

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
        <?php foreach ($vehicules as $vehicule): ?>
            <option value="<?= e($vehicule['vehicule_id']) ?>"
                <?= $entretien['vehicule_id'] == $vehicule['vehicule_id'] ? 'selected' : '' ?>>
                <?= e($vehicule['marque'] . ' ' . $vehicule['modele'] . ' - ' . $vehicule['immatriculation']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label>Maintenance type:</label>
    <input type="text" name="type_entretien" maxlength="100"
           value="<?= e($entretien['type_entretien']) ?>" required>

    <br><br>

    <label>Planned date:</label>
    <input type="date" name="date_prevue"
           value="<?= e($entretien['date_prevue']) ?>" required>

    <br><br>

    <label>Completion date (optional):</label>
    <input type="date" name="date_realisation"
           value="<?= e($entretien['date_realisation'] ?? '') ?>">

    <br><br>

    <label>Cost (centimes):</label>
    <input type="number" name="cout_centimes" min="0"
           value="<?= e($entretien['cout_centimes']) ?>" required>

    <br><br>

    <button type="submit">Update maintenance</button>

</form>

<br>

<a href="index.php">Back to maintenance list</a>

</body>
</html>
