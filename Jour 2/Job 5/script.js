

let barre = document.getElementById("barre");

window.addEventListener("scroll", function() {
    // calcul du % de scroll (0 → 100)
    let scrolled = (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100;
    // appliquer le pourcentage comme largeur de la barre
    barre.style.width = scrolled + "%";
});

// La division mini explication

// window.scrollY = C la distance (en pixels) que tu as déjà fait défiler depuis le haut de la page.
// Exemple : si tu n’as pas scrollé → scrollY = 0.


// document.body.scrollHeight = C la hauteur totale du document (tout le contenu, même ce qui dépasse de l’écran).
// Exemple : ta page fait 4096px de haut.


// window.innerHeight = C la hauteur visible de la fenêtre (la partie qu’on voit sans scroller).
// Exemple : ton écran affiche 800px en hauteur.


// document.body.scrollHeight - window.innerHeight = C la zone qu’on peut réellement scroller (hauteur totale – hauteur visible).
// Exemple : 4096 - 800 = 3296px → tu peux scroller sur 3296px max.



// window.scrollY / (document.body.scrollHeight - window.innerHeight)
// On divise ce qu’on a scrollé par le maximum possible.
// Résultat : un nombre entre 0 et 1.
// Exemple : si tu as scrollé 1648px →
// 1648 / 3296 = 0.5 → donc tu es à 50% de la page.


// * 100
// On multiplie par 100 pour avoir un pourcentage clair (0 → 100).
// Exemple : 0.5 * 100 = 50%.