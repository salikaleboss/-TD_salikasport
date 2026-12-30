
<?php
require_once __DIR__ . "/connexion.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nouveau = $_POST["nouveau_mot_de_passe"] ?? "";

    if (strlen($nouveau) < 8) {
        $message = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {

        $hash = password_hash($nouveau, PASSWORD_DEFAULT);

        $sql = "UPDATE clients
                SET mot_de_passe = ?
                WHERE email = ?";

        $requete = $connexion->prepare($sql);

        $requete->execute([
            $hash,
            "saliousall.ss@gmail.com"
        ]);

        if ($requete->rowCount() > 0) {
            $message = "Mot de passe modifié avec succès !";
        } else {
            $message = "Aucune modification effectuée. Vérifiez le compte.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialisation SALIKASPORT</title>
</head>
<body>

<h2>Nouveau mot de passe SALIKASPORT</h2>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">
    <label>Nouveau mot de passe</label>
    <input type="password"
           name="nouveau_mot_de_passe"
           minlength="8"
           required>

    <button type="submit">Modifier le mot de passe</button>
</form>

</body>
</html>
