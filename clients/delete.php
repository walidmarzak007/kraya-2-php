<?php
require_once "../config/db.php";

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);

if (!$id) {
    redirect("index.php");
}

try {
    $pdo = db();

    // Check if the client has reservations
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM reservations WHERE client_id = ?"
    );
    $stmt->execute([$id]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        exit("Cannot delete this client because they have reservations.");
    }

    // Delete the client
    $stmt = $pdo->prepare("DELETE FROM clients WHERE client_id = ?");
    $stmt->execute([$id]);

    redirect("index.php");

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Something went wrong. Please try again later.");
}