


// numbers = [];

//     "asc" = (a, b) => a - b;
//     "desc" = (a, b) => b - a;

// let tri_nb;
//     if (orders === "asc"){
//         return "asc"
//     } else{
//         return "desc"
//     }


function tri(numbers, orders){

// numbers.sort() → c’est une fonction qui range les éléments d’un tableau dans un certain ordre.
// Par défaut : trie comme des mots (ordre alphabétique).
// Avec une fonction de comparaison : tu peux lui dire comment comparer les nombres pour trier(croissant/decroissant).

    let compare;
        if (orders === "asc") compare = (a, b) => a - b;
        else if (orders === "desc") compare = (a, b) => b - a;


    numbers.sort(compare);

    return numbers

}

console.log(tri([5, 6, 3, 1], "asc")); // - +
console.log(tri([5, 6, 3, 1], "desc")); //+ -
