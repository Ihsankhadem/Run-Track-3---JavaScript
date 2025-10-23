

function citation(){

let citations = document.getElementById("citation").textContent;
console.log(citations);
}

// On attache l'écouteur au bouton
document.getElementById("button").addEventListener("click", citation);


