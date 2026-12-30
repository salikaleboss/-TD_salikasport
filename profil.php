
<?php
session_start();
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
exit;

require_once __DIR__ . '/connexion.php';

// Vérifier si le client est connecté
if (!isset($_SESSION["client_id"])) {
    header("Location: login.php");
    exit;
}

// Récupérer les informations du client
$sql = "SELECT id, nom, email, telephone, date_creation
        FROM clients
        WHERE id = ?";

$requete = $connexion->prepare($sql);
$requete->execute([$_SESSION["client_id"]]);

$client = $requete->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - SALIKASPORT</title>
</head>

<body>

    <h1>MON ESPACE CLIENT SALIKASPORT</h1>

    <h2>Bienvenue <?= htmlspecialchars($client["nom"]) ?> !</h2>

    <h3>Mes informations personnelles</h3>

    <p>Nom : <?= htmlspecialchars($client["nom"]) ?></p>

    <p>Email : <?= htmlspecialchars($client["email"]) ?></p>

    <p>Téléphone :
        <?= htmlspecialchars($client["telephone"] ?? "") ?>
    </p>

    <p>
        Date de création :
        <?= htmlspecialchars($client["date_creation"]) ?>
    </p>

    <a href="index.php">Retour à la boutique</a>

    <br><br>

    <a href="logout.php">Se déconnecter</a>

</body>
</html>
