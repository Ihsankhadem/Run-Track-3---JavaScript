


// les constantes ne changes pas
const jourssemaines = ["lundi","mardi","mercredi","jeudi","vendredi","samedi","dimanche"];
console.log(jourssemaines); 
// prends chaque valeur une par unepuis met a la ligne puis l'affiche ds la console
jourssemaines.forEach((element) => console.log(element));


// 2 facons presque similaires de faire


function afficherjourssemaines() {
    const jourssemaines = ["lundi","mardi","mercredi","jeudi","vendredi","samedi","dimanche"];
    jourssemaines.forEach(jour => console.log(jour));
}

afficherjourssemaines();
