<?php
require_once "../config/db.php";

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);

if (!$id) {
    redirect("index.php");
}

try {
    $pdo = db();

    // Check reservations
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM reservations WHERE vehicule_id = ?"
    );
    $stmt->execute([$id]);
    $reservations = $stmt->fetchColumn();

    if ($reservations > 0) {
        exit("Cannot delete this vehicle because it has reservations.");
    }

    // Check maintenance records
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM entretiens WHERE vehicule_id = ?"
    );
    $stmt->execute([$id]);
    $entretiens = $stmt->fetchColumn();

    if ($entretiens > 0) {
        exit("Cannot delete this vehicle because it has maintenance records.");
    }

    // Delete vehicle
    $stmt = $pdo->prepare(
        "DELETE FROM vehicules WHERE vehicule_id = ?"
    );
    $stmt->execute([$id]);

    redirect("index.php");

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Something went wrong. Please try again later.");
}