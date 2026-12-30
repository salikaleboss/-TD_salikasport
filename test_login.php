
<?php
// Page de connexion SALIKASPORT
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
        <p>Connectez-vous à votre compte.</p>

        <form action="login.php" method="POST">

            <label for="email">Adresse e-mail</label>
            <input type="email" name="email"
                   id="email" placeholder="Votre e-mail" required>

            <label for="password">Mot de passe</label>
            <input type="password" name="password"
                   id="password" placeholder="Votre mot de passe" required>

            <button type="submit">Se connecter</button>

        </form>

        <p>Vous n'avez pas de compte ?
            <a href="inscription.php">Créer un compte</a>
        </p>

        <a href="index.php">Retour à la boutique</a>

    </div>
</div>

</body>
</html>