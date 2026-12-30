<?php
require_once __DIR__ . "/connexion.php";

$email = "saliousall.ss@gmail.com";

$sql = "SELECT mot_de_passe FROM clients WHERE email = ?";
$requete = $connexion->prepare($sql);
$requete->execute([$email]);

$client = $requete->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    exit("Client introuvable !");
}

echo "Client trouvé !<br>";

$hash = $client["mot_de_passe"];

if (password_verify('TON_VRAI_MOT_DE_PASSE', $hash)) {
} else {
    echo "MOT DE PASSE INCORRECT !";
}
?>