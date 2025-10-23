

function sommenombrespremiers(nb) {

    for (let i = 2; i < nb; i++) {
        if (nb % i === 0) {
            console.log("nb n’est pas premier car divisible");
        } else {
            console.log("nb est premier car n'est pas divisible");
        }
    }

    return nb > 1;
}

console.log(sommenombrespremiers(4));



