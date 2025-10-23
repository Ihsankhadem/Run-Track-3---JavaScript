

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Les Nombres Premiers</title>

  <script src = "script.js"></script>
  
  <style>
    :root {
      --bleu: #1e3a8a;
      --bleu-clair: #3b82f6;
      --fond: #f0f4f8;
      --texte: #1f2937;
      --carte: #ffffff;
      --ombre: rgba(0, 0, 0, 0.1);
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--fond);
      color: var(--texte);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background: linear-gradient(135deg, var(--bleu), var(--bleu-clair));
      color: white;
      text-align: center;
      padding: 60px 20px;
    }

    header h1 {
      font-size: 3rem;
      margin: 0;
    }

    header p {
      font-size: 1.2rem;
      margin-top: 10px;
      opacity: 0.9;
    }

    main {
      max-width: 900px;
      margin: 40px auto;
      padding: 0 20px;
    }

    section {
      background-color: var(--carte);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px var(--ombre);
      margin-bottom: 30px;
    }

    h2 {
      color: var(--bleu);
    }

    ul {
      list-style: none;
      padding: 0;
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    ul li {
      background-color: var(--bleu-clair);
      color: white;
      padding: 10px 16px;
      border-radius: 8px;
      font-weight: bold;
      font-size: 1rem;
    }

    footer {
      background-color: var(--bleu);
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: auto;
    }

    @media (max-width: 600px) {
      header h1 {
        font-size: 2rem;
      }

      ul {
        flex-direction: column;
        align-items: center;
      }

      ul li {
        width: 60%;
        text-align: center;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>Les Nombres Premiers</h1>
    <p>Des nombres uniques, indivisibles, mystérieux...</p>
  </header>

  <main>
    <section>
      <h2>🧠 C’est quoi un nombre premier ?</h2>
      <p>Un <strong>nombre premier</strong> est un nombre entier supérieur à 1 qui n’a que deux diviseurs : 1 et lui-même.</p>
      <p>Exemples : 2, 3, 5, 7, 11... sont premiers. En revanche, 4, 6, 8 ne le sont pas.</p>
    </section>

    <section>
      <h2>🔢 Exemples de nombres premiers</h2>
      <ul>
        <li>2</li>
        <li>3</li>
        <li>5</li>
        <li>7</li>
        <li>11</li>
        <li>13</li>
        <li>17</li>
        <li>19</li>
        <li>23</li>
        <li>29</li>
        <li>31</li>
        <li>37</li>
        <li>41</li>
        <li>43</li>
        <li>47</li>
      </ul>
    </section>

    <section>
      <h2>💡 Faits amusants</h2>
      <ul>
        <li>2 est le seul nombre premier pair.</li>
        <li>Il existe une infinité de nombres premiers (démontré par Euclide).</li>
        <li>Certains nombres premiers peuvent avoir **des centaines de chiffres** !</li>
      </ul>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 — Les Nombres Premiers • Apprendre en s’amusant</p>
  </footer>

</body>
</html>
