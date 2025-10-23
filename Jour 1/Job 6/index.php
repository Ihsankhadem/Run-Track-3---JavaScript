
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Les Jours Super-Héros</title>
  <script src ="script.js"></script>
  <style>
    :root {
      --bleu: #0057b7;
      --rouge: #d72631;
      --jaune: #ffcb05;
      --vert: #28a745;
      --violet: #6f42c1;
      --orange: #fd7e14;
      --gris-clair: #f0f0f0;
      --texte: #222;
      --ombre: rgba(0, 0, 0, 0.15);
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--gris-clair);
      color: var(--texte);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      background: linear-gradient(135deg, var(--rouge), var(--bleu));
      color: white;
      padding: 80px 20px;
      text-align: center;
      box-shadow: 0 4px 10px var(--ombre);
    }

    header h1 {
      font-size: 3rem;
      margin: 0;
      letter-spacing: 3px;
      text-transform: uppercase;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.3);
    }

    header p {
      margin-top: 10px;
      font-size: 1.3rem;
      font-style: italic;
      opacity: 0.85;
    }

    main {
      flex-grow: 1;
      max-width: 1000px;
      margin: 40px auto;
      padding: 0 20px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 25px;
    }

    .day-card {
      background: white;
      border-radius: 16px;
      padding: 25px 20px;
      box-shadow: 0 6px 12px var(--ombre);
      display: flex;
      flex-direction: column;
      align-items: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: default;
      user-select: none;
    }

    .day-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 12px 24px var(--ombre);
    }

    .day-name {
      font-size: 1.8rem;
      font-weight: 700;
      margin: 0 0 12px 0;
      text-transform: uppercase;
      letter-spacing: 1.5px;
    }

    .day-hero {
      font-size: 4rem;
      margin-bottom: 15px;
      user-select: none;
    }

    .day-desc {
      font-size: 1rem;
      text-align: center;
      color: #444;
      line-height: 1.4;
    }

    .lundi {
      border-top: 5px solid var(--rouge);
    }
    .lundi .day-hero {
      color: var(--rouge);
    }

    .mardi {
      border-top: 5px solid var(--jaune);
    }
    .mardi .day-hero {
      color: var(--jaune);
    }

    .mercredi {
      border-top: 5px solid var(--vert);
    }
    .mercredi .day-hero {
      color: var(--vert);
    }

    .jeudi {
      border-top: 5px solid var(--orange);
    }
    .jeudi .day-hero {
      color: var(--orange);
    }

    .vendredi {
      border-top: 5px solid var(--bleu);
    }
    .vendredi .day-hero {
      color: var(--bleu);
    }

    .samedi {
      border-top: 5px solid var(--violet);
    }
    .samedi .day-hero {
      color: var(--violet);
    }

    .dimanche {
      border-top: 5px solid #9c27b0;
    }
    .dimanche .day-hero {
      color: #9c27b0;
    }

    footer {
      background-color: var(--texte);
      color: white;
      text-align: center;
      padding: 18px 10px;
      font-size: 0.9rem;
      box-shadow: 0 -4px 10px var(--ombre);
      margin-top: auto;
    }

    @media (max-width: 600px) {
      header h1 {
        font-size: 2.2rem;
      }

      .day-card {
        padding: 20px 15px;
      }

      .day-name {
        font-size: 1.4rem;
      }

      .day-hero {
        font-size: 3rem;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>Les Jours Super-Héros</h1>
    <p>Chaque jour a son super-pouvoir secret 💥</p>
  </header>

  <main>
    <article class="day-card lundi">
      <div class="day-hero">🔥</div>
      <h2 class="day-name">Lundi</h2>
      <p class="day-desc">Superforce pour démarrer la semaine à fond et vaincre la paresse !</p>
    </article>

    <article class="day-card mardi">
      <div class="day-hero">⚡</div>
      <h2 class="day-name">Mardi</h2>
      <p class="day-desc">Vitesse supersonique pour avancer vite dans tes projets.</p>
    </article>

    <article class="day-card mercredi">
      <div class="day-hero">🛡️</div>
      <h2 class="day-name">Mercredi</h2>
      <p class="day-desc">Bouclier invincible pour protéger ton énergie au milieu de la semaine.</p>
    </article>

    <article class="day-card jeudi">
      <div class="day-hero">🎯</div>
      <h2 class="day-name">Jeudi</h2>
      <p class="day-desc">Précision laser pour atteindre tous tes objectifs.</p>
    </article>

    <article class="day-card vendredi">
      <div class="day-hero">🌟</div>
      <h2 class="day-name">Vendredi</h2>
      <p class="day-desc">Charme magnétique pour finir la semaine en beauté.</p>
    </article>

    <article class="day-card samedi">
      <div class="day-hero">🕶️</div>
      <h2 class="day-name">Samedi</h2>
      <p class="day-desc">Pouvoir de détente absolue, parfait pour recharger les batteries.</p>
    </article>

    <article class="day-card dimanche">
      <div class="day-hero">🌙</div>
      <h2 class="day-name">Dimanche</h2>
      <p class="day-desc">Force mystique pour méditer, rêver et se préparer à la nouvelle aventure.</p>
    </article>
  </main>

  <footer>
    <p>© 2025 Les Jours Super-Héros – Tous droits réservés</p>
  </footer>

</body>
</html>
