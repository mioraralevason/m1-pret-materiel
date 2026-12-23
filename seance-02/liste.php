<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>
<!-- ... en-tête et navigation de la séance 1 ... -->
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-dark" data-bs-theme="dark">
      <div class="container">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h1 class="mb-3">Équipements</h1>
    <div class="table-responsive">
      <!-- Tableau des équipements avec les données de la base avec gestion affichage si liste vide -->
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <!-- Pastille de couleur selon l'état (comme en seance 1) / Comparaison insensible à la casse et insensible au accent-->
              <td>
                <?php if (iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', strtolower($eq['etat'])) === 'disponible'): ?>
                  <span class="badge text-bg-success"><?= e($eq['etat']) ?></span>
                <?php elseif (iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', strtolower($eq['etat'])) === 'prete'): ?>
                  <span class="badge text-bg-warning"><?= e($eq['etat']) ?></span>
                <?php elseif (iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', strtolower($eq['etat'])) === 'en panne'): ?>
                  <span class="badge text-bg-danger"><?= e($eq['etat']) ?></span>
                <?php else: ?>
                  <span class="badge text-bg-secondary"><?= iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', strtolower($eq['etat'])) ?></span>
                <?php endif; ?>
              </td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>

  <footer class="border-top py-3 mt-5 text-center text-body-secondary">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
