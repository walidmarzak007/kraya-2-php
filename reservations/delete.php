
<?php
require_once __DIR__ . '/../config/db.php';

$pdo = db();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid reservation ID.");
}

$stmt = $pdo->prepare("SELECT reservation_id FROM reservations WHERE reservation_id = ?");
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    exit("Reservation not found.");
}

$stmt = $pdo->prepare("DELETE FROM reservations WHERE reservation_id = ?");
$stmt->execute([$id]);

redirect('index.php');
