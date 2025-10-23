

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Les Jours de la Semaine</title>
    <script src = "script.js"></script>

  <style>
    :root {
      --bleu: #3b82f6;
      --vert: #10b981;
      --orange: #f97316;
      --violet: #8b5cf6;
      --rose: #ec4899;
      --jaune: #facc15;
      --gris-clair: #f3f4f6;
      --texte: #111827;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--gris-clair);
      color: var(--texte);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background: linear-gradient(90deg, var(--bleu), var(--violet));
      color: white;
      padding: 60px 20px;
      text-align: center;
      box-shadow: 0 4px 8px rgba(59,130,246,0.4);
    }

    header h1 {
      margin: 0;
      font-size: 3rem;
      letter-spacing: 2px;
    }

    main {
      flex: 1;
      max-width: 900px;
      margin: 40px auto;
      padding: 0 20px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
      gap: 20px;
    }

    .jour {
      background: white;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s ease;
      cursor: default;
    }

    .jour:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 15px rgba(0,0,0,0.15);
    }

    .jour h2 {
      margin: 0 0 10px 0;
      font-size: 1.5rem;
      color: var(--bleu);
    }

    /* Couleurs par jour */
    .lundi { border-top: 5px solid var(--bleu); }
    .mardi { border-top: 5px solid var(--vert); }
    .mercredi { border-top: 5px solid var(--orange); }
    .jeudi { border-top: 5px solid var(--violet); }
    .vendredi { border-top: 5px solid var(--rose); }
    .samedi { border-top: 5px solid var(--jaune); }
    .dimanche { border-top: 5px solid #ef4444; }

    .description {
      font-size: 1rem;
      color: #444;
      line-height: 1.4;
    }

    footer {
      background-color: var(--bleu);
      color: white;
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
      margin-top: auto;
      box-shadow: 0 -3px 8px rgba(59,130,246,0.4);
    }

    @media (max-width: 500px) {
      header h1 {
        font-size: 2rem;
      }

      main {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      }
    }
  </style>
</head>
<body>
  <header>
    <h1>Les Jours de la Semaine</h1>
    <p>Découvre les particularités de chaque jour</p>
  </header>

  <main>
    <div class="jour lundi">
      <h2>Lundi</h2>
      <p class="description">Le début de la semaine, souvent synonyme de nouveau départ.</p>
    </div>

    <div class="jour mardi">
      <h2>Mardi</h2>
      <p class="description">Un jour pour avancer avec énergie dans ses projets.</p>
    </div>

    <div class="jour mercredi">
      <h2>Mercredi</h2>
      <p class="description">Le milieu de la semaine, parfait pour faire le point.</p>
    </div>

    <div class="jour jeudi">
      <h2>Jeudi</h2>
      <p class="description">Un jour d’opportunités et de motivation renforcée.</p>
    </div>

    <div class="jour vendredi">
      <h2>Vendredi</h2>
      <p class="description">La fin de la semaine de travail, le début du weekend.</p>
    </div>

    <div class="jour samedi">
      <h2>Samedi</h2>
      <p class="description">Jour de détente, loisirs et activités en famille ou entre amis.</p>
    </div>

    <div class="jour dimanche">
      <h2>Dimanche</h2>
      <p class="description">Le jour du repos, pour se ressourcer avant une nouvelle semaine.</p>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 Découvre les jours • Tous droits réservés</p>
  </footer>
</body>
</html>
