

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Jours Fériés en France</title>

  <script src ="script.js"></script>

  <style>
    :root {
      --bleu-france: #0055a4;
      --blanc: #ffffff;
      --rouge-france: #ef4135;
      --gris-clair: #f5f5f5;
      --ombre: rgba(0, 0, 0, 0.1);
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--gris-clair);
      color: #222;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background: linear-gradient(135deg, var(--bleu-france), var(--rouge-france));
      color: var(--blanc);
      text-align: center;
      padding: 70px 20px;
      box-shadow: 0 4px 10px var(--ombre);
    }

    header h1 {
      margin: 0;
      font-size: 3rem;
      text-transform: uppercase;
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
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .holiday-card {
      background-color: var(--blanc);
      border-radius: 12px;
      padding: 25px 20px;
      box-shadow: 0 4px 12px var(--ombre);
      transition: transform 0.3s ease;
      text-align: center;
    }

    .holiday-card:hover {
      transform: translateY(-8px);
    }

    .holiday-card h2 {
      margin: 0 0 10px;
      color: var(--bleu-france);
    }

    .holiday-date {
      font-size: 1.1rem;
      color: var(--rouge-france);
      margin-bottom: 10px;
      font-weight: bold;
    }

    .holiday-desc {
      font-size: 0.95rem;
      color: #444;
    }

    footer {
      background-color: var(--bleu-france);
      color: var(--blanc);
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
      margin-top: auto;
    }

    @media (max-width: 600px) {
      header h1 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>Jours Fériés Français</h1>
    <p>Les fêtes nationales et religieuses à ne pas manquer 🎉</p>
  </header>

  <main>
    <div class="holiday-card">
      <h2>Jour de l'An</h2>
      <p class="holiday-date">1er janvier</p>
      <p class="holiday-desc">On célèbre le début de la nouvelle année. Bonne année ! 🥳</p>
    </div>

    <div class="holiday-card">
      <h2>Fête du Travail</h2>
      <p class="holiday-date">1er mai</p>
      <p class="holiday-desc">Célébration des travailleurs avec des brins de muguet. 🌼</p>
    </div>

    <div class="holiday-card">
      <h2>Victoire 1945</h2>
      <p class="holiday-date">8 mai</p>
      <p class="holiday-desc">Commémoration de la fin de la Seconde Guerre mondiale en Europe.</p>
    </div>

    <div class="holiday-card">
      <h2>Fête Nationale</h2>
      <p class="holiday-date">14 juillet</p>
      <p class="holiday-desc">Commémoration de la prise de la Bastille. Feux d’artifice et défilés ! 🇫🇷</p>
    </div>

    <div class="holiday-card">
      <h2>Assomption</h2>
      <p class="holiday-date">15 août</p>
      <p class="holiday-desc">Fête chrétienne dédiée à la Vierge Marie.</p>
    </div>

    <div class="holiday-card">
      <h2>La Toussaint</h2>
      <p class="holiday-date">1er novembre</p>
      <p class="holiday-desc">Jour pour honorer les morts et se recueillir au cimetière.</p>
    </div>

    <div class="holiday-card">
      <h2>Armistice 1918</h2>
      <p class="holiday-date">11 novembre</p>
      <p class="holiday-desc">Fin de la Première Guerre mondiale. Hommage aux soldats tombés.</p>
    </div>

    <div class="holiday-card">
      <h2>Noël</h2>
      <p class="holiday-date">25 décembre</p>
      <p class="holiday-desc">Fête familiale autour des cadeaux, de la paix et de la magie. 🎄</p>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 - Liste des jours fériés en France. Tous droits réservés.</p>
  </footer>

</body>
</html>
