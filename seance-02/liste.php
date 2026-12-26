<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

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
        </tbody>
      </table>
    </div>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
