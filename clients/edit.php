<?php
require_once "../config/db.php";

$pdo = db();
$errors = [];

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);

if (!$id) {
    redirect("index.php");
}

$stmt = $pdo->prepare("SELECT * FROM clients WHERE client_id = ?");
$stmt->execute([$id]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    redirect("index.php");
}

$nom = $client["nom"];
$prenom = $client["prenom"];
$telephone = $client["telephone"];
$email = $client["email"] ?? "";
$date_permis = $client["date_permis"] ?? "";
$ville = $client["ville"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $date_permis = trim($_POST["date_permis"] ?? "");
    $ville = trim($_POST["ville"] ?? "");

    if (mb_strlen($nom) < 2 || mb_strlen($nom) > 40) {
        $errors[] = "Nom must contain between 2 and 40 characters.";
    }

    if (mb_strlen($prenom) < 2 || mb_strlen($prenom) > 40) {
        $errors[] = "Prénom must contain between 2 and 40 characters.";
    }

    if (!preg_match('/^06[0-9]{8}$/', $telephone)) {
        $errors[] = "Telephone must have 10 digits and start with 06.";
    }

    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email.";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                "UPDATE clients
                 SET nom = ?, prenom = ?, telephone = ?,
                     email = ?, date_permis = ?, ville = ?
                 WHERE client_id = ?"
            );

            $stmt->execute([
                $nom,
                $prenom,
                $telephone,
                $email ?: null,
                $date_permis ?: null,
                $ville ?: null,
                $id
            ]);

            redirect("index.php");
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = "Unable to update client. Check that the telephone is not already used.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Client - Kraya</title>
</head>
<body>

<h1>Edit Client</h1>

<?php foreach ($errors as $error): ?>
    <p style="color: red;"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="POST">
    <label>Nom:</label><br>
    <input type="text" name="nom" value="<?= e($nom) ?>" required><br><br>

    <label>Prénom:</label><br>
    <input type="text" name="prenom" value="<?= e($prenom) ?>" required><br><br>

    <label>Téléphone:</label><br>
    <input type="text" name="telephone" value="<?= e($telephone) ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= e($email) ?>"><br><br>

    <label>Date du permis:</label><br>
    <input type="date" name="date_permis" value="<?= e($date_permis) ?>"><br><br>

    <label>Ville:</label><br>
    <input type="text" name="ville" value="<?= e($ville) ?>"><br><br>

    <button type="submit">Update Client</button>
</form>

<br>
<a href="index.php">Back to clients</a>

</body>
</html>