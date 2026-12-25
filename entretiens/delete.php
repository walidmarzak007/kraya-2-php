
<?php
require_once __DIR__ . '/../config/db.php';

$pdo = db();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid maintenance ID.");
}

$stmt = $pdo->prepare(
    "SELECT entretien_id FROM entretiens WHERE entretien_id = ?"
);
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    exit("Maintenance record not found.");
}

$stmt = $pdo->prepare(
    "DELETE FROM entretiens WHERE entretien_id = ?"
);
$stmt->execute([$id]);

redirect('index.php');
