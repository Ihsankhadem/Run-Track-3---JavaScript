
function jourtravail(date){

    const joursFeries = [
    "2020-01-01", // Jour de l'An
    "2020-04-13", // Lundi de Pâques
    "2020-05-01", // Fête du Travail
    "2020-05-08", // Victoire 1945
    "2020-05-21", // Ascension
    "2020-06-01", // Lundi de Pentecôte
    "2020-07-14", // Fête Nationale
    "2020-08-15", // Assomption
    "2020-11-01", // Toussaint
    "2020-11-11", // Armistice 1918
    "2020-12-25"  // Noël
    ];

// Transformer la date au format date YYYY-MM-DD
    let year = date.getFullYear();
    let month = String(date.getMonth() + 1).padStart(2, "0");// ne pas commencer janvier a 0
    let day = String(date.getDate()).padStart(2, "0");
    let formatdate = `${year}-${month}-${day}`;

// Vérifier si c'est un jour férié si la date est parmi les 11 dates feriés
    if (joursFeries.includes(formatdate)) {
        console.log(`Le ${day}/${month}/${year} est un jour férié`);
    }
// Vérifier si c'est samedi = 6 ou dimanche = 0 car en JS on commence a dimanche et on fini samedi
    else if (date.getDay() === 0 || date.getDay() === 6) {
        console.log(`Non, le ${day}/${month}/${year} est un week-end`);
    }
// Sinon = jour travaillé ds la semaine
    else {
        console.log(`Oui, le ${day}/${month}/${year} est un jour travaillé`);
    }
}

jourtravail(new Date("2020-01-01")); // le jour de l'an
jourtravail(new Date("2020-05-02")); // un jour travaillé
jourtravail(new Date("2020-05-03")); // dimanche



