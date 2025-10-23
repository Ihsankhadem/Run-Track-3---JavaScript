<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aventure dans la nature</title>
    <script src = "script.js"></script>

<style>

    :root {
      --vert: #2e8b5690;
      --beige: #f5f5dc;
      --brun: #4b3832;
      --blanc: #ffffff80;
      --gris-clair: #e0e0e0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background-color: var(--beige);
      color: var(--brun);
    }

    header {
      background-image: url('paysage-montagne.jpg');
      background-size: cover;
      background-position: center;
      color: var(--blanc);
      text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.6);
      padding: 120px 20px;
      text-align: center;
    }

    h1 {
      font-size: 52px;
      margin-bottom: 10px;
    }

    header p {
      font-size: 22px;
    }

    main {
      padding: 40px 20px;
      max-width: 1000px;
      margin: 0 auto;
    }

    section {
      background-color: var(--blanc);
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      margin-bottom: 30px;
      transition: transform 0.3s;
    }

    section:hover {
      transform: scale(1.02);
    }

    h2 {
      color: var(--vert);
    }

    a {
      display: inline-block;
      margin-top: 15px;
      background-color: var(--vert);
      color: var(--blanc);
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 5px;
      transition: background-color 0.3s;
    }

    a:hover {
      background-color: #256d45;
    }

    footer {
      background-color: var(--brun);
      color: var(--beige);
      padding: 20px;
      text-align: center;
      font-size: 14px;
    }

    @media (max-width: 600px) {
      h1 {
        font-size: 36px;
      }

      header {
        padding: 80px 20px;
      }

      section {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <header>
    <h1>Bienvenue dans l'aventure !</h1>
    <p>Explorez les merveilles de la nature</p>
  </header>

  <main>
    <section>
      <h2>Randonnée en montagne</h2>
      <p>Découvrez des paysages à couper le souffle lors de nos randonnées guidées.</p>
      <a href="#">En savoir plus</a>
    </section>

    <section>
      <h2>Kayak sur la rivière</h2>
      <p>Pagayez au fil de l'eau et admirez la faune et la flore environnantes.</p>
      <a href="#">Réservez votre excursion</a>
    </section>

    <section>
      <h2>Camping sous les étoiles</h2>
      <p>Passez une nuit inoubliable en pleine nature, bercé par le chant des grillons.</p>
      <a href="#">Découvrez nos forfaits</a>
    </section>
  </main>

  <footer>
    <p>&copy; 2023 Aventure dans la nature. Tous droits réservés.</p>
  </footer>
</body>
</html>
