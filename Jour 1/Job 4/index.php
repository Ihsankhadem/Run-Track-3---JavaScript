<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Années Bissextiles</title>

    <script src = "script.js"></script>
    
  <style>
    :root {
      --bleu: #3a6ea5;
      --bleu-clair: #e3f2fd;
      --gris-fonce: #2c3e50;
      --blanc: #ffffff;
      --rouge: #e74c3c;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--bleu-clair);
      color: var(--gris-fonce);
      line-height: 1.6;
    }

    header {
      background-color: var(--bleu);
      color: var(--blanc);
      text-align: center;
      padding: 80px 20px;
    }

    header h1 {
      font-size: 48px;
      margin-bottom: 10px;
    }

    header p {
      font-size: 20px;
    }

    main {
      max-width: 900px;
      margin: 40px auto;
      padding: 0 20px;
    }

    section {
      background-color: var(--blanc);
      margin-bottom: 30px;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      transition: transform 0.2s;
    }

    section:hover {
      transform: scale(1.01);
    }

    h2 {
      color: var(--bleu);
      margin-top: 0;
    }

    footer {
      background-color: var(--gris-fonce);
      color: var(--blanc);
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }

    .highlight {
      color: var(--rouge);
      font-weight: bold;
    }

    @media (max-width: 600px) {
      header h1 {
        font-size: 36px;
      }

      section {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>L'Énigme des Années Bissextiles</h1>
    <p>Pourquoi certains mois de février comptent-ils 29 jours ?</p>
  </header>

  <main>
    <section>
      <h2>📜 Histoire</h2>
      <p>Le calendrier grégorien, utilisé aujourd’hui dans la majeure partie du monde, a été introduit en 1582 pour corriger les décalages du calendrier julien. Pour aligner notre année civile avec l'année solaire, une journée supplémentaire est ajoutée tous les 4 ans : le <span class="highlight">29 février</span>.</p>
    </section>

    <section>
      <h2>📐 Règles</h2>
      <p>Une année est <span class="highlight">bissextile</span> si :</p>
      <ul>
        <li>Elle est divisible par 4</li>
        <li>Mais pas par 100, sauf si elle est aussi divisible par 400</li>
      </ul>
      <p>Par exemple :</p>
      <ul>
        <li>✔️ 2020 → Bissextile</li>
        <li>❌ 1900 → Pas bissextile</li>
        <li>✔️ 2000 → Bissextile</li>
      </ul>
    </section>

    <section>
      <h2>✨ Curiosités</h2>
      <p>Le 29 février est une date spéciale ! Elle n’apparaît que tous les 4 ans, ce qui rend les anniversaires ce jour-là très rares. On les appelle parfois les <span class="highlight">"bissextilés"</span>.</p>
      <p>On estime qu'environ 5 millions de personnes sont nées un 29 février dans le monde.</p>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 Fête des Bissextiles • Dernière mise à jour : Septembre 2025</p>
  </footer>

</body>
</html>
