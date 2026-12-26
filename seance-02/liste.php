<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
// Expérience A : recherche sur la désignation (liste.php?q=...)
// Corrigé : requête préparée, la valeur de q est envoyée à part et n'est jamais lue comme du SQL
$q = trim($_GET['q'] ?? '');
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
$stmt->execute(['%' . $q . '%']);
$equipements = $stmt->fetchAll();

//Conversion pastille couleur
$couleurs_etat = [
    'disponible' => 'success',
    'prêté' => 'warning',
    'en panne' => 'danger'
];

?>
<!-- ... en-tête et navigation de la séance 1 ... -->
<?php
$titre = 'Équipements';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">
    <h1 class="mb-3">Équipements</h1>
    <!-- Formulaire de recherche sur la désignation, envoyé en GET -->
    <form action="liste.php" method="get" class="d-flex gap-2 mb-3" role="search">
      <label for="q" class="visually-hidden">Rechercher une désignation</label>
      <input type="search" id="q" name="q" class="form-control" placeholder="Rechercher une désignation" value="<?= e($q) ?>">
      <button type="submit" class="btn btn-outline-primary">Rechercher</button>
    </form>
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
                <?php $etat = strtolower($eq['etat']); ?>
                <?php if (isset($couleurs_etat[$etat])): ?>
                  <span class="badge text-bg-<?= $couleurs_etat[$etat] ?>"><?= e($eq['etat']) ?></span>
                <?php else: ?>
                  <span class="badge text-bg-secondary"><?= e($eq['etat']) ?></span>
                <?php endif; ?>
              </td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($equipements)): ?>
            <tr><td colspan="4" class="text-center">Aucun équipement trouvé.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
