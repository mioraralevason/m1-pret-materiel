<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

//recuperation et verification de l'id de l'equipement
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    http_response_code(404);
    exit("Équipement introuvable.");
}

//recupération de l'équipement correspondant à l'id
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$stmt->execute([$id]);
$equipement = $stmt->fetch();
if (!$equipement) {
    http_response_code(404);
    exit("Équipement introuvable.");
}

//recuperation de l'historique des prêts pour cet équipement
$stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
$stmt->execute([$id]);
$prets = $stmt->fetchAll();


?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($equipement['reference']) ?> | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <a href="liste.php" class="d-inline-block mb-3">← Retour à la liste</a>

    <article class="card mb-4">
      <div class="card-body">
        <h1 class="card-title h5 mb-3"><?= e($equipement['reference']) ?> - <?= e($equipement['designation']) ?></h1>
        <p class="card-text"><strong>État :</strong> <?= e($equipement['etat']) ?></p>
        <!-- Emprunter disponible uniquement si l'état est "disponible" -->
        <?php if (strtolower($equipement['etat']) === 'disponible'): ?>
          <a href="formulaire.php?equipement=<?= e($equipement['id']) ?>" class="btn btn-primary">Emprunter</a>
        <?php endif; ?>
      </div>
    </article>

    <h2 class="h5">Historique des prêts</h2>
    <ul class="list-group">
      <?php if (empty($prets)): ?>
        <li class="list-group-item">Aucun prêt enregistré pour cet équipement.</li>
      <?php else: ?>
        <?php foreach ($prets as $pret): ?>
          <li class="list-group-item">
            <strong><?= e($pret['emprunteur']) ?></strong> - Sorti le <?= e($pret['date_sortie']) ?>, <?php if(!empty($pret['date_retour_effective'])) { echo "retourné le " . e($pret['date_retour_effective']); } elseif(!empty($pret['date_retour_prevue'])) { echo "retour prévu le " . e($pret['date_retour_prevue']); } else { echo "non retourné"; } ?>
            <?php if(!empty($pret['remarques'])): ?>
              <br><em>Remarques :</em> <?= e($pret['remarques']) ?>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      <?php endif; ?>
    </ul>
  </main>

  <footer class="border-top py-3 mt-5 text-center text-body-secondary">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
