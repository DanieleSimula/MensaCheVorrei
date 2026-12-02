<!DOCTYPE html>
<html lang="it">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/custom.css" rel="stylesheet">
</head>


<body>
  <?php
  session_start();
  include 'config/connect2DB.php';

  try {
    $stmt = $conn->query("CALL GetNotizie()");
    $notizie = $stmt->fetchAll();

  } catch (PDOException $e) {
    $notizie = [];
  }

  $pageTitle = "Home";
  include 'component/navbar.php';
  ?>




  <header class="hero">
    <?php $bafflesCount = 18; $bafflesSeed = 7; include 'component/baffles.php'; ?>
    <div class="container">
      <div class="hero-panel">
        <span class="kicker">Mensa universitaria</span>
        <h1>Il pranzo, senza la fila.</h1>
        <p>Consulta il menù del giorno, controlla i tuoi pasti e acquistali online prima di arrivare.</p>
        <div class="d-flex flex-wrap gap-2">
          <a href="menu.php" class="btn btn-primary btn-lg">Vedi il menù</a>
          <a href="contact.php" class="btn btn-outline-dark btn-lg">Dove siamo</a>
        </div>
      </div>
    </div>
  </header>

  <div class="container my-5">
    <div class="section-title">
      <h2>Ultime notizie</h2>
    </div>


    <?php if (empty($notizie)): ?>
      <div class="alert alert-info text-center">
        <h5>Nessuna notizia al momento</h5>
        <p class="mb-0">Torna a trovarci presto per aggiornamenti!</p>
      </div>

    <?php else: ?>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

        <?php foreach ($notizie as $notizia): ?>
          <div class="col">
            <div class="card news-card h-100">

              <?php if ($notizia['immagine']): ?>
                <img src="<?= $notizia['immagine'] ?> " class="card-img-top" alt="">
              <?php endif; ?>

              <div class="card-body">
                <h5 class="card-title">
                  <?= $notizia['titolo'] ?>
                </h5>
                <p class="card-text">
                  <?= $notizia['descrizione'] ?>
                </p>
                <a href="notizia.php?id=<?= $notizia['id'] ?>" class="btn btn-primary">Leggi di più</a>
              </div>

              <div class="card-footer text-muted">
                <?= date('d/m/Y', strtotime($notizia['dataPubblicazione'])) ?>
              </div>

            </div>
          </div>
        <?php endforeach; ?>

      </div>
    <?php endif; ?>


  </div>

  <?php
  include 'component/footer.php';
  ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>

</html>