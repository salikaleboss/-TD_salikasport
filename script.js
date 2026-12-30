
alert("Bienvenue dans la boutique SALIKASPORT !");

const produits = [
    {
        id: 1,
        nom: "Maillot de football",
        prix: 12000,
        image: "images/maillot.jpg"
    },
    {
        id: 2,
        nom: "Chaussures de sport",
        prix: 25000,
        image: "images/chaussures.jpg"
    },
    {
        id: 3,
        nom: "Ballon de football",
        prix: 15000,
        image: "images/ballon.jpg"
    },
    {
        id: 4,
        nom: "Accessoires de sport",
        prix: 8000,
        image: "images/accessoires.jpg"
    }
];

let panier = [];

const listeProduits = document.getElementById("listeProduits");

function afficherProduits(liste = produits) {
    listeProduits.innerHTML = "";

    liste.forEach(produit => {
        listeProduits.innerHTML += `
            <div class="carte">
                <img src="${produit.image}" alt="${produit.nom}">
                <h3>${produit.nom}</h3>
                <p>${produit.prix} FCFA</p>
                <button onclick="ajouterPanier(${produit.id})">
                    Ajouter au panier
                </button>
            </div>
        `;
    });
}

function ajouterPanier(id) {
    let produit = produits.find(p => p.id === id);
    let article = panier.find(p => p.id === id);

    if (article) {
        article.quantite++;
    } else {
        panier.push({...produit, quantite: 1});
    }

    afficherPanier();
}

function afficherPanier() {
    let contenu = document.getElementById("contenuPanier");
    let total = 0;
    let nombre = 0;

    contenu.innerHTML = "";

    panier.forEach(produit => {
        total += produit.prix * produit.quantite;
        nombre += produit.quantite;

        contenu.innerHTML += `
            <p>
                ${produit.nom} -
                ${produit.prix} FCFA
                <button onclick="modifierQuantite(${produit.id}, 1)">+</button>
                ${produit.quantite}
                <button onclick="modifierQuantite(${produit.id}, -1)">-</button>
            </p>
        `;
    });

    document.getElementById("total").textContent = total;
    document.getElementById("nombrePanier").textContent = nombre;
}

function modifierQuantite(id, valeur) {
    let produit = panier.find(p => p.id === id);

    produit.quantite += valeur;

    if (produit.quantite <= 0) {
        panier = panier.filter(p => p.id !== id);
    }

    afficherPanier();
}

document.getElementById("recherche").addEventListener("input", function() {
    let resultat = produits.filter(p =>
        p.nom.toLowerCase().includes(this.value.toLowerCase())
    );

    afficherProduits(resultat);
});

document.getElementById("ouvrirPanier").addEventListener("click", () => {
    document.getElementById("panier").scrollIntoView({
        behavior: "smooth"
    });
});

document.getElementById("commander").addEventListener("click", () => {
    if (panier.length === 0) {
        alert("Votre panier est vide !");
        return;
    }

    alert("Votre commande est prête ! Contactez-nous pour finaliser.");
});

afficherProduits();
