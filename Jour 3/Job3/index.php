
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Jeu du Taquin - La Plateforme_</title>
  <link rel="stylesheet" href="style.css" />
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body>

  <header>
    <h1>Jeu du Taquin - La Plateforme_</h1>
    <p>Recompose le logo ci-dessous en déplaçant les cases avec les flèches du clavier.</p>
  </header>

  <main>

    <section id="modele">
      <h2>Modèle à reconstituer :</h2>
      <img src="img/photo.jpg" alt="Modèle du taquin" />
      <h2>Jouons :</h2>
    </section>

    <div id="message"></div>

    <section id="plateau">
      <div class="case" id="c1"><img src="img/img1.jpg" alt="1" /></div>
      <div class="case" id="c2"><img src="img/img2.jpg" alt="2" /></div>
      <div class="case" id="c3"><img src="img/img3.jpg" alt="3" /></div>
      <div class="case" id="c4"><img src="img/img4.jpg" alt="4" /></div>
      <div class="case" id="c5"><img src="img/img5.jpg" alt="5" /></div>
      <div class="case" id="c6"><img src="img/img6.jpg" alt="6" /></div>
      <div class="case" id="c7"><img src="img/img7.jpg" alt="7" /></div>
      <div class="case" id="c8"><img src="img/img8.jpg" alt="8" /></div>
      <div class="case caseVide" id="c9"></div>
    </section>

    <section id="controls">
      <button id="recommencer">Recommencer</button>
      <button id="order">Remettre dans l'ordre</button>
    </section>

  </main>

  <footer>
    <p>Projet Job 3 - réalisé avec jQuery | © La Plateforme_</p>
  </footer>

  <script src="script.js"></script>
</body>
</html>
