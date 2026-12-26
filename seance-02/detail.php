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
<?php
$titre = $equipement['reference'];
$page = '';
require __DIR__ . '/inc/header.php';
?>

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
            <!-- Expérience B : corrigé, nom de l'emprunteur échappé avec e() (htmlspecialchars) -->
            <strong><?= e($pret['emprunteur']) ?></strong> - Sorti le <?= e($pret['date_sortie']) ?>, <?php if(!empty($pret['date_retour_effective'])) { echo "retourné le " . e($pret['date_retour_effective']); } elseif(!empty($pret['date_retour_prevue'])) { echo "retour prévu le " . e($pret['date_retour_prevue']); } else { echo "non retourné"; } ?>
            <?php if(!empty($pret['remarques'])): ?>
              <br><em>Remarques :</em> <?= e($pret['remarques']) ?>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      <?php endif; ?>
    </ul>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
