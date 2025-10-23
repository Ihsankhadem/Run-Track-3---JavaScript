
let blocage = false;

function winner() {
  // récupérer les cases dans l'ordre visuel du plateau
  const $cases = $("#plateau").children(".case, .caseVide");

  // nb de case = 9 cases
  if ($cases.length !== 9) return false;

  // vérifier les 8 premières cases : img1..img8 en ordre
  for (let i = 0; i < 8; i++) {
    const $case = $cases.eq(i);
    const $img = $case.find("img");

    //nb d'img manquant -> pas gagné
    if ($img.length === 0) return false;

    // extraire le numéro du fichier, acceptons .jpg .jpeg .png
    const src = ($img.attr("src") || "").toLowerCase();
    const m = src.match(/img(\d+)\.(jpg|jpeg|png)$/);
    if (!m) return false;

    const num = parseInt(m[1], 10);
    if (num !== i + 1) return false; // ex : img1 doit être en position 0
  }

  // la dernière case (index 8) doit être vide (pas d'image) OR avoir la classe caseVide
  const $last = $cases.eq(8);
  if ($last.find("img").length > 0) return false;

  return true; // toutes les vérifs passent -> gagné
}



$("#recommencer").click(function () {
  blocage = false;
  $("#message").text("").css("color", "");

  const $plateau = $("#plateau");

  //  On retire la case vide avant de mélanger
  const $cases = $plateau.children(".case").not(".caseVide").toArray();

  // Mélange les 8 cases avec images
  $cases.sort(() => Math.random() - 0.5);

  //  On vide le plateau et réinsère les 8 cases mélangées
  $plateau.empty().append($cases);

  // On recrée UNE SEULE case vide à la fin
  $plateau.append('<div class="case caseVide" id="c9"></div>');
});



$("#order").click(function () {
  const $plateau = $("#plateau");
  $plateau.empty(); // Vide tout

  // Recrée les 9 cases dans l’ordre
  for (let i = 1; i <= 8; i++) {
    $plateau.append(`<div class="case" id="c${i}"><img src="img/img${i}.jpg"></div>`);
  }
  $plateau.append('<div class="case caseVide" id="c9"></div>');
});



$(document).on("keydown", function(e){
    if (blocage) return; 
    let $cases = $(".case , .caseVide");
    let $vide = $(".caseVide");
// Trouve la position de la case vide dans le plateau
// La méthode .index() en jQuery sert à connaître la position d’un élément par rapport à un ensemble d’éléments sélectionnés.
    let indexVide = $cases.index($vide);
    const nbColumn = 3;

    let indexTarget;

    switch (e.which){
        case 37: // gauche
            indexTarget = indexVide + 1;
            break;
        case 38: // haut
            indexTarget = indexVide + nbColumn;
            break;
        case 39: // droite
            indexTarget = indexVide - 1;
            break;
        case 40: // bas
            indexTarget = indexVide - nbColumn;
            break;
        default:
            return; // ignorer les autres touches
    }


// trouver la case voisine (à échanger avec la case vide)
    let $target = $cases.eq(indexTarget);

// si elle existe et n'est pas vide
    if ($target.length > 0 && !$target.hasClass("caseVide")) {

        // déplacer directement l'image dans la case vide
        let $image = $target.find("img"); // on sélectionne l'image dans la case cible
        $image.appendTo($vide);           // on la déplace dans la case vide

        // Met à jour les classes (la vide devient pleine, l'autre devient vide)
        $target.addClass("caseVide");
        $vide.removeClass("caseVide");


    if (winner()) {
    $("#message").text("Bravo ! Vous avez réussi !").css("color","purple");
    blocage = true;

        }
    }
});




// NNNAAAAANNNNNNNNN

// btn recommencer met ds le desordre apres que le user est reussi la partie
// $("#recommencer").click(function(){
//     let plateau = $("#plateau");
//     let img = plateau.children().toArray();
//     img.sort(() => Math.random() - 0.5);
//     plateau.empty().append(img);
// // Remet une seule case vide (à la fin) après mélange
//     $(".case").removeClass("vide").last().addClass("vide");
// });