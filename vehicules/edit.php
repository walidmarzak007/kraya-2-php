<?php
require_once "../config/db.php";

$pdo = db();
$errors = [];

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);

if (!$id) {
    redirect("index.php");
}

$stmt = $pdo->prepare("SELECT * FROM vehicules WHERE vehicule_id = ?");
$stmt->execute([$id]);
$vehicule = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$vehicule) {
    redirect("index.php");
}

$immatriculation = $vehicule["immatriculation"];
$marque = $vehicule["marque"];
$modele = $vehicule["modele"];
$annee = $vehicule["annee"];
$carburant = $vehicule["carburant"];
$couleur = $vehicule["couleur"];
$prix = $vehicule["prix_jour_centimes"];
$kilometrage = $vehicule["kilometrage"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $immatriculation = strtoupper(trim($_POST["immatriculation"] ?? ""));
    $marque = trim($_POST["marque"] ?? "");
    $modele = trim($_POST["modele"] ?? "");
    $annee = trim($_POST["annee"] ?? "");
    $carburant = trim($_POST["carburant"] ?? "");
    $couleur = trim($_POST["couleur"] ?? "");
    $prix = trim($_POST["prix"] ?? "");
    $kilometrage = trim($_POST["kilometrage"] ?? "");

    if (!preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/', $immatriculation)) {
        $errors[] = "Immatriculation must look like 12345-A-6.";
    }

    if (strlen($marque) < 2 || strlen($marque) > 50) {
        $errors[] = "Marque must contain 2 to 50 characters.";
    }

    if (strlen($modele) < 1 || strlen($modele) > 50) {
        $errors[] = "Modèle must contain 1 to 50 characters.";
    }

    $anneeValide = filter_var($annee, FILTER_VALIDATE_INT);
    if ($anneeValide === false || $anneeValide < 1901 || $anneeValide > 2155) {
        $errors[] = "Please enter a valid year.";
    }

    if ($carburant === "" || strlen($carburant) > 20) {
        $errors[] = "Carburant is required (maximum 20 characters).";
    }

    if ($couleur === "" || strlen($couleur) > 30) {
        $errors[] = "Couleur is required (maximum 30 characters).";
    }

    $prixValide = filter_var($prix, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 20000, "max_range" => 80000]
    ]);

    if ($prixValide === false) {
        $errors[] = "Price must be between 20000 and 80000 centimes.";
    }

    $kilometrageValide = filter_var($kilometrage, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 0]
    ]);

    if ($kilometrageValide === false) {
        $errors[] = "Kilométrage must be a positive whole number.";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                "UPDATE vehicules
                 SET immatriculation = ?, marque = ?, modele = ?,
                     annee = ?, carburant = ?, couleur = ?,
                     prix_jour_centimes = ?, kilometrage = ?
                 WHERE vehicule_id = ?"
            );

            $stmt->execute([
                $immatriculation,
                $marque,
                $modele,
                $anneeValide,
                $carburant,
                $couleur,
                $prixValide,
                $kilometrageValide,
                $id
            ]);

            redirect("index.php");

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = "Unable to update vehicle. Check that the registration number is not already used.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Vehicle - Kraya</title>
</head>
<body>

<h1>Edit Vehicle</h1>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="POST">

    <label>Immatriculation:</label><br>
    <input type="text" name="immatriculation" value="<?= e($immatriculation) ?>" required><br><br>

    <label>Marque:</label><br>
    <input type="text" name="marque" value="<?= e($marque) ?>" required><br><br>

    <label>Modèle:</label><br>
    <input type="text" name="modele" value="<?= e($modele) ?>" required><br><br>

    <label>Année:</label><br>
    <input type="number" name="annee" value="<?= e($annee) ?>" required><br><br>

    <label>Carburant:</label><br>
    <input type="text" name="carburant" value="<?= e($carburant) ?>" required><br><br>

    <label>Couleur:</label><br>
    <input type="text" name="couleur" value="<?= e($couleur) ?>" required><br><br>

    <label>Prix par jour (centimes):</label><br>
    <input type="number" name="prix" value="<?= e($prix) ?>" min="20000" max="80000" required><br><br>

    <label>Kilométrage:</label><br>
    <input type="number" name="kilometrage" value="<?= e($kilometrage) ?>" min="0" required><br><br>

    <button type="submit">Update Vehicle</button>

</form>

<br>
<a href="index.php">Back to vehicles</a>

</body>
</html>