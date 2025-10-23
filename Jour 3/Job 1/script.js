

$(document).ready(function(){
    //Inverse l'état de visibilité de h1 lors d'un clic sur #b1     
    $("#b1").click(function(){
        $("h1").toggle();
    });
    
    //Inverse progressivement l'état de visibilité de h2 lors d'un 
    //clic sur #b2 en conservant la fonction d'accélération par défaut
    $("#b2").click(function(){
        $("h2").toggle(2000, function(){
            alert("Etat de visibilité du titre a changé");
        });
    });
});



// le code permet d'afficher/cacher instantanément un élément h1 lorsque l'utilisateur clique sur le bouton b1, 
// et d'afficher/cacher progressivement un élément h2 lorsque l'utilisateur clique sur le bouton b2, 
// en affichant un message une fois l'animation terminée.

// .toggle() = Inverser l'état de visibilité.
// Sans arguments = Changement instantané.
// Avec arguments = Animation progressive + fonction de rappel.
