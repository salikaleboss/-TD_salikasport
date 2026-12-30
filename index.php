<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SALIKASPORT</title>
    <link rel="stylesheet" href="style.css">
</head>
<?php if (isset($_SESSION["client_id"])): ?>
    <p>
        Bienvenue sur SALIKASPORT,
        <?= htmlspecialchars($_SESSION["client_nom"]) ?> !
    </p>
    <a href="logout.php">Se déconnecter</a>
<?php else: ?>
    <a href="login.php">Se connecter</a>
<?php endif; ?>
<body>

    <?php if (isset($_SESSION["client_id"])): ?>

    <div class="bienvenue-client">
        <h3>
            Bienvenue sur SALIKASPORT,
            <?= htmlspecialchars($_SESSION["client_nom"]) ?> !
        </h3>

        <a href="logout.php">Se déconnecter</a>
    </div>

<?php else: ?>

    <a href="login.php">Se connecter</a>

<?php endif; ?>
    
    <header>

        <div class="logo">
            SALIKA<span>SPORT</span>
        </div>

        <nav>
            <ul>
                <li><a href="#accueil">Accueil</a></li>
                <li><a href="#produits">Produits</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>

        <button class="panier">
            🛒 Panier (0)
        </button>

    </header>

    

        <main id="accueil">

        <h1>Bienvenue chez SALIKASPORT</h1>

        <p>Tout pour votre passion du sport !</p>

        <button>Découvrir nos produits</button>

    </main>


<section id="produits">

    <h2>Nos produits sportifs</h2>

    <p class="description">
        Découvrez nos meilleurs équipements sportifs.
    </p>

    <div class="conteneur-produits">

        
        <div class="carte">

            <img src="images/maillot.jpg" alt="Maillot de football">

            <h3>Maillot de football</h3>

            <p>6 000 FCFA</p>

            <button>Ajouter au panier</button>

        </div>

        
        <div class="carte">

            <img src="images/crampons.jpg" alt="Chaussures de sport">

            <h3>Chaussures de sport</h3>

            <p>15000 FCFA</p>

            <button>Ajouter au panier</button>

        </div>

        
        <div class="carte">

            <img src="images/ballons.jpg" alt="Ballon de football">

            <h3>Ballon de football</h3>

            <p>10 000 FCFA</p>

            <button>Ajouter au panier</button>

        </div>

        
        <div class="carte">

            <img src="images/accessoires (1).jpg" alt="Bande de résistance">

            <h3>Bande de résistance</h3>

            <p>8 000 FCFA</p>

            <button>Ajouter au panier</button>

        </div>

    </div>

</section>

    

</body>

<footer class="footer-salikasport">

    <div class="footer-container">

        <!-- Présentation -->
        <div class="footer-section">
            <h2>SALIKA<span>SPORT</span></h2>
            <p>
                Votre boutique de matériel sportif.
                Retrouvez des équipements et vêtements
                de sport de qualité.
            </p>
        </div>

        <!-- Navigation -->
        <div class="footer-section">
            <h3>Navigation</h3>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="#produits">Nos produits</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>

        <!-- Services -->
        <div class="footer-section" id="services">
            <h3>Nos services</h3>
            <ul>
                <li>Vente de matériel sportif</li>
                <li>Vêtements de sport</li>
                <li>Conseils sportifs</li>
                <li>Livraison de commandes</li>
            </ul>
        </div>

        <!-- Contact -->
        <div class="footer-section" id="contact">
            <h3>SALIKASPORT</h3>
            <p>Téléphone : [775985944]</p>
            <p>Email : [saliousall.ss@gmail.com]</p>
            <p>Localisation : Sénégal</p>
            <p>Paiement : Wave et Orange Money</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>
            &copy; 2026 SALIKASPORT.
            Tous droits réservés.
        </p>
    </div>

</footer>

</html>
