

// récupérer la balise textarea qu'on met ds une var pour mieux l'utiliser
let zone = document.getElementById("keylogger");

// À chaque fois que quelqu’un appuie sur une touche du clavier, exécute cette fonction .
// event: contient des infos sur la touche pressée (par ex. "a", "b", "Enter", etc.).
document.addEventListener("keydown", function(event) {

// vérifier que la touche est une lettre (a-z uniquement)
// Elle teste si la touche est une seule lettre de l’alphabet (majuscule ou minuscule)
    if (/^[a-z]$/i.test(event.key)) {

// si le curseur est dans le textarea
// document.activeElement renvoie l'élément actif dans le document.
// document.activeElement → c’est l’élément sur lequel tu es en train d’écrire.
        if (document.activeElement === zone) {
            zone.value += event.key + event.key; // ajoute 2 fois la lettre
        } 
// sinon le curseur n'est PAS dans le textarea
        else {
        // ajoute 1 fois la lettre   
            zone.value += event.key; 
        }
    }
}); 


// Tu appuies sur une touche du clavier.
// JS regarde si c’est une lettre.

    // Si oui :
        // Si tu écris dans le <textarea> → la lettre est ajoutée deux fois.
    // Sinon → la lettre est ajoutée une seule fois.