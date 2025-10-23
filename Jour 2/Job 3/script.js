
 let compteur = 0;

function addone(){
    compteur += 1;
    document.getElementById("compteur").textContent = compteur;
}
// Quand on clique sur le bouton avec l’id “button”, la fonction addone() se lance
document.getElementById("button").addEventListener("click", addone)
