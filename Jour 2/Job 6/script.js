

// tableau avec les touches du Konami code ds l’ordre
let konami = ["ArrowUp", "ArrowUp", "ArrowDown", "ArrowDown", "ArrowLeft", "ArrowRight", "ArrowLeft", "ArrowRight", "b", "a"];

// Créer une var position qui va suivre jusqu’où l’utilisateur est allé correctement.
let position = 0;

// Écouter les touches appuyées
document.addEventListener("keydown", function(event){
console.log("Touche pressée :", event.key); // debug : voir les touches sur lesquelles on appuie

// Si la touche correspond à celle attendue dans la séquence → incrémente
    if (konami[position] === event.key){
        position++;
    }else {
        position = 0;  
    } 
// Si position atteint la longueur du tableau Konami, alors l’utilisateur a bien entré tout le code → la séquence est réussie.
    if (position === konami.length) {
        alert("Konami code activé :>!");
        document.body.classList.add("konami"); // activer le style
        position = 0; // remettre à zéro pour recommencer
}

});

