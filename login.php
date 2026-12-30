
<?php
session_start();

require_once __DIR__ . '/connexion.php';

$message = "";

if (isset($_GET["inscription"]) && $_GET["inscription"] === "ok") {
    $message = "Votre compte a été créé. Connectez-vous !";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["password"] ?? "";

    $sql = "SELECT id, nom, email, mot_de_passe
            FROM clients
            WHERE email = ?";

    $requete = $connexion->prepare($sql);
    $requete->execute([$email]);

    $client = $requete->fetch(PDO::FETCH_ASSOC);

    if ($client && password_verify(
        $mot_de_passe,
        $client["mot_de_passe"]
    )) {

      session_regenerate_id();

        $_SESSION["client_id"] = $client["id"];
        $_SESSION["client_nom"] = $client["nom"];
        $_SESSION["client_email"] = $client["email"];

        header("Location: index.php");
        exit;
        echo "SESSION LOGIN : " . session_id();
exit;
    } else {
        $message = "Adresse e-mail ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion SALIKASPORT</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-container">
    <div class="login-box">

        <h1>SALIKA<span>SPORT</span></h1>
        <h2>Bienvenue !</h2>

        <p><?= htmlspecialchars($message) ?></p>

        <form method="POST" action="login.php">

            <label>Adresse e-mail</label>
            <input type="email" name="email"
                   placeholder="Votre e-mail" required>

            <label>Mot de passe</label>
            <input type="password" name="password"
                   placeholder="Votre mot de passe" required>

            <button type="submit">Se connecter</button>

        </form>

        <p>
            Vous n'avez pas de compte ?
            <a href="inscription.php">Créer un compte</a>
        </p>

        <a href="index.php">Retour à la boutique</a>

    </div>
</div>

</body>
</html>
