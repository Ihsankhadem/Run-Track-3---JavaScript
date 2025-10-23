// À chaque clic, le code regarde si la citation existe pour décider d’ajouter ou d’enlever le texte

function showhide(){
// Cherche sur la page si un élément avec l’identifiant (id) “article” existe déjà sinon elle vaut null
let article = document.getElementById("article");
// verifie si article exitse
if (document.getElementById('article') ){
// si oui , supprime id = article
    article.remove();
}else{
// si elle n'existe pas , creer l'element article
    let articlenew = document.createElement("article");
// donner un element un id
    articlenew.id = "article";
// afficher le texte
    articlenew.textContent = "L'important n'est pas la chute, mais l'atterrissage.";
// ajoute l’article avec la citation sur la page.
    document.body.appendChild(articlenew);
    }
}

document.getElementById("button").addEventListener("click", showhide);
// Quand on clique sur le bouton avec l’id “button”, la fonction showhide() se lance