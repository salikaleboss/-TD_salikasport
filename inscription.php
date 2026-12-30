
<?php
require_once __DIR__ . '/connexion.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    if ($nom === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($mot_de_passe) < 8) {

        $message = "Vérifiez vos informations. Le mot de passe doit contenir au moins 8 caractères.";

    } else {

        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO clients (nom, email, telephone, mot_de_passe)
                    VALUES (?, ?, ?, ?)";

            $requete = $connexion->prepare($sql);
            $requete->execute([$nom, $email, $telephone, $hash]);

            header("Location: login.php?inscription=ok");
            exit;

        } catch (PDOException $e) {
            $message = "Cette adresse e-mail est peut-être déjà utilisée.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription SALIKASPORT</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-container">
    <div class="login-box">

        <h1>SALIKA<span>SPORT</span></h1>
        <h2>Créer un compte</h2>

        <p><?= htmlspecialchars($message) ?></p>

        <form method="POST" action="inscription.php">

            <label>Nom complet</label>
            <input type="text" name="nom" required>

            <label>Adresse e-mail</label>
            <input type="email" name="email" required>

            <label>Téléphone</label>
            <input type="tel" name="telephone">

            <label>Mot de passe (8 caractères minimum)</label>
            <input type="password" name="mot_de_passe"
                   minlength="8" required>

            <button type="submit">Créer mon compte</button>

        </form>

        <p>Déjà inscrit ?
            <a href="login.php">Se connecter</a>
        </p>

    </div>
</div>

</body>
</html>
