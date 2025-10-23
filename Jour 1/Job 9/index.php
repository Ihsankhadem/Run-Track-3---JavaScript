
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tri de Nombres</title>
   <script src = "script.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f2f2f2;
      padding: 40px;
      text-align: center;
    }
    h1 {
      color: #333;
    }
    input, select, button {
      padding: 10px;
      margin: 10px;
      font-size: 16px;
    }
    #result {
      margin-top: 20px;
      font-size: 18px;
      color: #006600;
    }
  </style>
</head>
<body>

  <h1>Fonction de Tri de Nombres</h1>

  <p>Entrez des nombres séparés par des virgules :</p>
  <input type="text" id="numbersInput" placeholder="ex: 5,3,8,1">
  
  <p>Choisissez l'ordre :</p>
  <select id="orderSelect">
    <option value="asc">Ascendant</option>
    <option value="desc">Descendant</option>
  </select>

  <br>
  <button onclick="handleTri()">Trier</button>

  <div id="result"></div>

  <script>
    function tri(numbers, order) {
      // Algorithme de tri simple (type tri à bulles)
      for (let i = 0; i < numbers.length; i++) {
        for (let j = 0; j < numbers.length - i - 1; j++) {
          let condition = order === 'asc'
            ? numbers[j] > numbers[j + 1]
            : numbers[j] < numbers[j + 1];
          if (condition) {
            // Échange
            let temp = numbers[j];
            numbers[j] = numbers[j + 1];
            numbers[j + 1] = temp;
          }
        }
      }
      return numbers;
    }

    function handleTri() {
      const input = document.getElementById('numbersInput').value;
      const order = document.getElementById('orderSelect').value;
      const numbers = input.split(',').map(num => parseFloat(num.trim())).filter(n => !isNaN(n));

      if (numbers.length === 0) {
        document.getElementById('result').innerText = "Veuillez entrer des nombres valides.";
        return;
      }

      const sorted = tri(numbers, order);
      document.getElementById('result').innerText = `Résultat (${order}): [${sorted.join(', ')}]`;
    }
  </script>

</body>
</html>
