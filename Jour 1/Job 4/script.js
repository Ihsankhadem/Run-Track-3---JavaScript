
function bissextile(annee) {
// ( divisible par 4  ET pas divisible par 100 ) OU divisible par 400)

  if ((annee % 4 === 0 && annee % 100 !== 0) || (annee % 400 === 0)) {
    return true 
  } else {
    return false
  }
}

alert("le code marche sur la console !");
console.log(bissextile(2020)); // true
console.log(bissextile(1900)); // false
console.log(bissextile(2000)); // true
console.log(bissextile(2019)); // false

