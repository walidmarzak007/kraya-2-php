<?php
require_once "../config/db.php";

$pdo = db();
$errors = [];

$clients = $pdo->query("SELECT client_id, nom, prenom FROM clients ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$vehicules = $pdo->query("SELECT vehicule_id, marque, modele, immatriculation, prix_jour_centimes FROM vehicules ORDER BY marque")->fetchAll(PDO::FETCH_ASSOC);

$client_id = "";
$vehicule_id = "";
$date_debut = "";
$date_fin = "";
$prix = "";
$caution = "0";
$statut = "en_attente";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $client_id = trim($_POST["client_id"] ?? "");
    $vehicule_id = trim($_POST["vehicule_id"] ?? "");
    $date_debut = trim($_POST["date_debut"] ?? "");
    $date_fin = trim($_POST["date_fin"] ?? "");
    $prix = trim($_POST["prix"] ?? "");
    $caution = trim($_POST["caution"] ?? "0");
    $statut = $_POST["statut"] ?? "";

    $clientValid = filter_var($client_id, FILTER_VALIDATE_INT);
    $vehiculeValid = filter_var($vehicule_id, FILTER_VALIDATE_INT);

    if ($clientValid === false) {
        $errors[] = "Please select a valid client.";
    }

    if ($vehiculeValid === false) {
        $errors[] = "Please select a valid vehicle.";
    }

    if ($date_debut === "" || $date_fin === "" || $date_fin < $date_debut) {
        $errors[] = "End date must be on or after start date.";
    }

    $prixValid = filter_var($prix, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 20000, "max_range" => 80000]
    ]);

    if ($prixValid === false) {
        $errors[] = "Daily price must be between 20000 and 80000 centimes.";
    }

    $cautionValid = filter_var($caution, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 0, "max_range" => 500000]
    ]);

    if ($cautionValid === false) {
        $errors[] = "Deposit must be between 0 and 500000 centimes.";
    }

    $allowedStatuses = ["en_attente", "confirmee", "en_cours", "terminee", "annulee"];

    if (!in_array($statut, $allowedStatuses, true)) {
        $errors[] = "Invalid reservation status.";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO reservations
                (client_id, vehicule_id, date_debut, date_fin,
                 prix_jour_centimes, caution_centimes, statut)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $clientValid,
                $vehiculeValid,
                $date_debut,
                $date_fin,
                $prixValid,
                $cautionValid,
                $statut
            ]);

            redirect("index.php");

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = "Unable to create reservation. Check the selected client and vehicle.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Reservation - Kraya</title>
</head>
<body>

<h1>Add a Reservation</h1>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="POST">

    <label>Client:</label><br>
    <select name="client_id" required>
        <option value="">Select client</option>
        <?php foreach ($clients as $client): ?>
            <option value="<?= e($client["client_id"]) ?>"
                <?= $client_id == $client["client_id"] ? "selected" : "" ?>>
                <?= e($client["nom"] . " " . $client["prenom"]) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Vehicle:</label><br>
    <select name="vehicule_id" required>
        <option value="">Select vehicle</option>
        <?php foreach ($vehicules as $vehicule): ?>
            <option value="<?= e($vehicule["vehicule_id"]) ?>"
                <?= $vehicule_id == $vehicule["vehicule_id"] ? "selected" : "" ?>>
                <?= e($vehicule["marque"] . " " . $vehicule["modele"] . " - " . $vehicule["immatriculation"]) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Start date:</label><br>
    <input type="date" name="date_debut" value="<?= e($date_debut) ?>" required><br><br>

    <label>End date:</label><br>
    <input type="date" name="date_fin" value="<?= e($date_fin) ?>" required><br><br>

    <label>Daily price (centimes):</label><br>
    <input type="number" name="prix" value="<?= e($prix) ?>" min="20000" max="80000" required><br><br>

    <label>Deposit (centimes):</label><br>
    <input type="number" name="caution" value="<?= e($caution) ?>" min="0" max="500000" required><br><br>

    <label>Status:</label><br>
    <select name="statut">
        <option value="en_attente">En attente</option>
        <option value="confirmee">Confirmée</option>
        <option value="en_cours">En cours</option>
        <option value="terminee">Terminée</option>
        <option value="annulee">Annulée</option>
    </select><br><br>

    <button type="submit">Save Reservation</button>

</form>

<br>
<a href="index.php">Back to reservations</a>

</body>
</html>