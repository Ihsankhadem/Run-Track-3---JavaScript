

🎮 Jeu du Taquin – La Plateforme_
🧩 Description

Ce projet est une version web du jeu du Taquin, développé en HTML, CSS et JavaScript (avec jQuery).
Le but est de reconstituer une image découpée en 8 morceaux, en déplaçant les cases à l’aide des flèches du clavier.
Une case vide permet de faire glisser les morceaux.


🧠 Pourquoi cette syntaxe
1. jQuery pour la simplicité

L’utilisation de jQuery ($("#id").click(function(){ ... })) permet :
d’éviter le JavaScript natif plus verbeux (document.querySelector / addEventListener);
d’accéder facilement aux éléments du DOM avec les sélecteurs CSS ($(".case"));
de manipuler les éléments avec des méthodes courtes (.append(), .removeClass(), .eq()).

2. Mélange des cases (#recommencer)
let img = plateau.children().toArray();
img.sort(() => Math.random() - 0.5);
plateau.empty().append(img);


.toArray() transforme les éléments jQuery en tableau.
.sort(() => Math.random() - 0.5) crée un mélange aléatoire.
.empty().append(img) vide le plateau et réinsère les cases dans le nouvel ordre.

Cette syntaxe est concise et évite de recalculer les positions manuellement.

3. Reconstruction du plateau (#order)
$plateau.empty();
for (let i = 1; i <= 8; i++) {
  $plateau.append(`<div class="case" id="c${i}"><img src="img/img${i}.jpg"></div>`);
}
$plateau.append('<div class="case caseVide" id="c9"></div>');


Plutôt que de tenter de trier les éléments existants (qui gardent leur position dans la grille CSS),
on recrée directement les cases dans l’ordre.
C’est plus fiable et garantit un affichage correct, sans superposition.

4. Déplacement avec les flèches
$(document).on("keydown", function(e){
  let indexVide = $cases.index($vide);
  const nbColumn = 3;
  ...
  let $target = $cases.eq(indexTarget);
});


.index() : trouve la position de la case vide dans la grille.

.eq(index) : sélectionne une case précise dans la liste.

.appendTo($vide) : déplace l’image dans la case vide.
Ce système est plus lisible et flexible que de recalculer des coordonnées (x, y).


🎨 CSS Grid pour la disposition

Le plateau utilise :

display: grid;
grid-template-columns: repeat(3, 100px);
Cela permet une mise en page automatique et responsive des cases,
sans devoir gérer les positions avec position: absolute.



🧾 Résumé des choix techniques
Fonction	Choix syntaxique	Raison
Sélecteurs	jQuery ($("#id"))	Lisible et rapide
Mélange	.sort(() => Math.random() - 0.5)	Simple et efficace
Réinitialisation	Reconstruction complète	Fiable avec display: grid
Déplacement	.appendTo()	Manipulation directe du DOM
CSS Grid	display: grid	Organisation visuelle automatique







PARTIE 2 :

Je l’ai rédigé comme un mélange entre une explication technique et une histoire vivante, pour que tu puisses t’en servir aussi bien à l’écrit qu’à l’oral.

# 🧩 Jeu du Taquin - La Plateforme_

Un mini-jeu en JavaScript / jQuery inspiré du célèbre **Jeu du Taquin**.  
Le but : reconstituer une image coupée en 8 morceaux en déplaçant les cases à l’aide des **flèches du clavier**.  
Une case reste vide pour permettre le mouvement.

---

## 🚀 Fonctionnalités

- Déplacement des cases avec les flèches du clavier  
- Bouton **"Recommencer"** : mélange les cases aléatoirement  
- Bouton **"Remettre dans l’ordre"** : restaure le plateau d’origine  
- Détection automatique de la victoire  
- Message de félicitations et blocage du jeu quand le joueur a gagné  

---

## 🧠 Structure du code

### 1️⃣ Le gardien du jeu

```js
let blocage = false;


Cette variable bloque le clavier une fois que le joueur a gagné.
Tant qu’elle vaut false, le joueur peut bouger les cases.
Quand elle passe à true, les déplacements sont désactivés.

2️⃣ Le juge : function winner()

Cette fonction vérifie si toutes les cases sont bien en ordre et si la dernière case est vide.
Elle retourne true si le joueur a gagné, sinon false.

function winner() {
  const $cases = $("#plateau").children(".case, .caseVide");

  if ($cases.length !== 9) return false;

  for (let i = 0; i < 8; i++) {
    const $case = $cases.eq(i);
    const $img = $case.find("img");

    if ($img.length === 0) return false;

    const src = ($img.attr("src") || "").toLowerCase();
    const m = src.match(/img(\d+)\.(jpg|jpeg|png)$/);
    if (!m) return false;

    const num = parseInt(m[1], 10);
    if (num !== i + 1) return false;
  }

  const $last = $cases.eq(8);
  if ($last.find("img").length > 0) return false;

  return true;
}


🧩 Explications simples :

$("#plateau") → sélectionne le plateau du jeu.
.children() → récupère les cases.
.eq(i) → sélectionne la case à la position i.
.find("img") → cherche l’image dans cette case.
match() + regex → extrait le numéro du fichier (img1.jpg, img2.jpg, etc.).
Si tout est dans l’ordre et que la dernière case est vide → victoire !

3️⃣ Le magicien du chaos : bouton “Recommencer”

Ce bouton mélange les cases de manière aléatoire pour recommencer une partie.

$("#recommencer").click(function () {
  blocage = false;
  $("#message").text("").css("color", "");

  const $plateau = $("#plateau");
  const $cases = $plateau.children(".case").not(".caseVide").toArray();

  $cases.sort(() => Math.random() - 0.5);

  $plateau.empty().append($cases);
  $plateau.append('<div class="case caseVide" id="c9"></div>');
});


🌀 Ce qu’il fait :

Réactive le jeu (blocage = false).
Supprime tout message de victoire.
Récupère les 8 cases (sauf la case vide).
Mélange ces cases avec sort(() => Math.random() - 0.5).
Vide le plateau, remet les cases dans un ordre aléatoire.
Recrée une seule case vide à la fin.

4️⃣ Le nettoyeur : bouton “Remettre dans l’ordre”

Recrée un plateau parfait, dans l’ordre d’origine.

$("#order").click(function () {
  const $plateau = $("#plateau");
  $plateau.empty();

  for (let i = 1; i <= 8; i++) {
    $plateau.append(`<div class="case" id="c${i}"><img src="img/img${i}.jpg"></div>`);
  }
  $plateau.append('<div class="case caseVide" id="c9"></div>');
});

5️⃣ Le joueur : gestion du clavier

Le joueur déplace les cases à l’aide des flèches directionnelles.
Chaque touche correspond à un calcul de position de la case voisine.

$(document).on("keydown", function(e) {
  if (blocage) return;

  let $cases = $(".case , .caseVide");
  let $vide = $(".caseVide");
  let indexVide = $cases.index($vide);
  const nbColumn = 3;
  let indexTarget;

  switch (e.which) {
    case 37: indexTarget = indexVide + 1; break; // gauche
    case 38: indexTarget = indexVide + nbColumn; break; // haut
    case 39: indexTarget = indexVide - 1; break; // droite
    case 40: indexTarget = indexVide - nbColumn; break; // bas
    default: return;
  }

  let $target = $cases.eq(indexTarget);

  if ($target.length > 0 && !$target.hasClass("caseVide")) {
    let $image = $target.find("img");
    $image.appendTo($vide);

    $target.addClass("caseVide");
    $vide.removeClass("caseVide");

    if (winner()) {
      $("#message").text("Bravo ! Vous avez réussi !").css("color","green");
      blocage = true;
    }
  }
});


🎮 Comment ça marche :

Touche	Effet	Calcul de la case cible
← gauche	déplace la case de droite dans la vide	+1
↑ haut	déplace la case du dessous	+3
→ droite	déplace la case de gauche	-1
↓ bas	déplace la case du dessus	-3

Ensuite :

.eq() → sélectionne la case à bouger.

.find("img") → trouve l’image à déplacer.

.appendTo($vide) → déplace l’image dans la case vide.

.addClass() / .removeClass() → met à jour les classes pour indiquer quelle case est vide maintenant.

Enfin, winner() vérifie si le plateau est complété.
Si oui, le message “Bravo !” s’affiche en vert et le jeu se bloque.

💡 Concepts jQuery utilisés
Méthode	Rôle
.click()	détecte un clic sur un bouton
.on("keydown")	détecte une touche pressée
.children()	récupère les éléments enfants d’un conteneur
.eq(n)	sélectionne l’élément nᵒ
.find()	cherche un élément à l’intérieur d’un autre
.append() / .appendTo()	ajoute ou déplace un élément dans le DOM
.empty()	vide le contenu d’un élément
.addClass() / .removeClass()	ajoute ou retire une classe CSS
.text() / .css()	modifie le texte ou le style d’un élément
.length	compte le nombre d’éléments sélectionnés
🧩 Résumé en mode conte

Il était une fois un plateau de 9 cases.
Huit contenaient des fragments d’image, une était vide.
Le joueur déplaçait les cases avec ses flèches pendant qu’un juge (winner()) surveillait l’ordre.
Un gardien (blocage) empêchait de rejouer après la victoire.
Deux magiciens, Recommencer et Remettre dans l’ordre, pouvaient soit tout mélanger, soit tout ranger.
Et quand tout était enfin parfait… le message “Bravo !” apparaissait en vert. 💚

🏁 Technologies utilisées

HTML5 – structure du jeu
CSS3 – mise en forme et disposition en grille
JavaScript (jQuery) – logique du jeu et interactions clavier