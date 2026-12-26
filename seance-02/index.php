<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

// Défi D : nombre d'équipements par état, en une seule requête de regroupement
// FETCH_KEY_PAIR donne un tableau ['Disponible' => 2, 'Prêté' => 1, ...]
$nb_par_etat = $pdo->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')->fetchAll(PDO::FETCH_KEY_PAIR);

// États possibles (contrainte CHECK de schema.sql) et couleur de leur pastille, pour afficher aussi les états à 0
$etats = [
    'Disponible' => 'success',
    'Prêté' => 'warning',
    'En panne' => 'danger'
];

$titre = 'Accueil';
$page = 'index';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">
    <h1>Prêt de matériel</h1>
    <p class="lead">Consultez les équipements disponibles et enregistrez un prêt.</p>

    <!-- Tableau de bord : nombre d'équipements par état -->
    <h2 class="h5 mt-4">Tableau de bord</h2>
    <div class="row g-3 mb-4">
      <?php foreach ($etats as $etat => $couleur): ?>
        <div class="col-sm-4">
          <div class="card text-center">
            <div class="card-body">
              <p class="display-6 mb-1"><?= (int) ($nb_par_etat[$etat] ?? 0) ?></p>
              <span class="badge text-bg-<?= $couleur ?>"><?= e($etat) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <a href="liste.php" class="btn btn-primary">Voir les équipements</a>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
