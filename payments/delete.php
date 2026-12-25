
<?php
require_once "../config/db.php";

$pdo = db();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid payment ID.");
}

$stmt = $pdo->prepare("SELECT paiement_id FROM paiements WHERE paiement_id = ?");
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    exit("Payment not found.");
}

$stmt = $pdo->prepare("DELETE FROM paiements WHERE paiement_id = ?");
$stmt->execute([$id]);

redirect('index.php');
