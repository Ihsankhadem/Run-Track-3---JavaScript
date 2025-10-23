


// JQuery

$("#b3").click(function(){
    let cadre = $("#cadre");
    let photo = cadre.children().toArray();
    photo.sort(() => Math.random() - 0.5);
    cadre.empty().append(photo);
});

$("#cadre2, #cadre").on("click", ".arc", function(){
    let cadre2 = $("#cadre2");
    $(this).appendTo(cadre2);
});






// JS

// let img = document.getElementById("img");

// // J ARRIVE PAS A REMETTRE DS L ORDRE


// $(document).ready(function(){
// // effacer
//     $('#b2').click(function(){
//         $("img").hide();
//         images = 0;
//         alert("l'arc en ciel s'efface ATTENTIOOONN");
//     });

// // affichage
//     $('#b1').click(function(){
//         $(".arc").show();
//          alert("l'arc en ciel APPARAAIITT !!!!!");
//     });


// // melanger

//  $("#b3").click(function(){

// // let parent = $("body");
// // → On dit où se trouvent les images.
// // Ici, elles sont directement dans le <body>, donc c’est notre “boîte principale”.

// // On définit où sont les images. Ici, elles sont dans le body, mais tu peux les mettre ds une zone pour mieux organiser class="arc".
//         let parent = $("body"); 

// // let images = $(".arc");
// // → On sélectionne toutes les images de l’arc-en-ciel (celles avec la classe .arc).
// // On sélectionne toutes les images qui ont la class arc
//         let images = $(".arc");

// // → On tire un nombre aléatoire entre 0 et i.
// // Ce nombre correspond à une image au hasard dans la liste.
// // On lance une boucle qui part de la dernière image vers la première
//         for (let i = images.length - 1; i >= 0; i--) {
// // On choisit un nbre aléatoire entre 0 et i. C l’index d’une image qu’on va déplacer.
//             let rand = Math.floor(Math.random() * (i + 1));
// // On déplace l’image choisie dans le body et on remélange  
//             parent.append(images[rand]);
//         }
//         alert("Les images sont mélangées !");
//     });


// // sauvegarde de l'ordre initial
//     const arcContainer = $(".arc").first().parent();
//     const originalOrder = $(".arc").toArray();

//     $("#b4").click(function(){
//         // remettre dans l'ordre initial
//         for (let el of originalOrder) {
//             $(el).appendTo(arcContainer);
//         }
//         $(".arc").show();
//         alert("Les images sont remises dans l'ordre !");
//     });

// });

