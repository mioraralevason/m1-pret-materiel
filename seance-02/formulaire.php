<!--La même page affiche le formulaire (requête GET) et traite l'envoi (requête POST) -->
<?php
  require __DIR__ . '/inc/db.php';
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);

  $pdo = connecter();

  $erreurs = [];

  //Traitement de l'envoi du formulaire
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //Récupération des données du formulaire
    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement = trim($_POST['equipement'] ?? '');
    $date_sortie = trim($_POST['date_sortie'] ?? '');
    $date_retour = trim($_POST['date_retour'] ?? '');
    $remarques = trim($_POST['remarques'] ?? '');

    //Validation des données et enregistrement dans la base de données si tout est correct
    if ($emprunteur === '') {
      $erreurs[] = "Le nom de l'emprunteur est requis.";
    }
    if ($email === '') {
    $erreurs[] = "L'e-mail est requis.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($equipement === '') {
      $erreurs[] = "L'équipement est requis.";
    }
    if ($date_sortie === '') {
      $erreurs[] = "La date de sortie est requise.";
    }
    if ($date_retour === '') {
      $erreurs[] = "La date de retour est requise.";
    }
    if (!empty($date_sortie) && !empty($date_retour) && $date_sortie > $date_retour) {
      $erreurs[] = "La date de sortie ne peut pas être postérieure à la date de retour.";
    }
    if (empty($erreurs)) {
      // Enregistrement du prêt dans la base de données
      // Passage de l'état de l'équipement à "Prêté"
      // Une seule transaction pour garantir la cohérence des données
      //validation que l'équipement est bien disponible avant l'insertion du prêt
      if ($equipement === '' || !filter_var($equipement, FILTER_VALIDATE_INT) || $equipement <= 0) {
          $erreurs[] = "Veuillez sélectionner un équipement valide.";
      } else {
          $stmt = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
          $stmt->execute([$equipement]);
          $etat = $stmt->fetchColumn();

          if ($etat === false || strtolower($etat) !== 'disponible') {
              $erreurs[] = "Cet équipement n'existe pas ou n'est plus disponible.";
          }
      }
    }
    if (empty($erreurs)) {
      $pdo->beginTransaction();
      try {
        // Insertion du prêt
        $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$emprunteur, $email, $equipement, $date_sortie, $date_retour, $remarques]);
        // Mise à jour de l'état de l'équipement
        $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
        $stmt->execute(['Prêté', $equipement]);
        $pdo->commit();
        // Redirection vers la page de l'équipement concerné après l'enregistrement
        header('Location: detail.php?id=' . (int)$equipement);
        exit;
      } catch (Exception $e) {
        $pdo->rollBack();
        $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt : " . $e->getMessage();
      }
    }

  }
  // Récupération des équipements disponibles pour afficher le formulaire
  $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
  $equipements_disponibles = array_filter($equipements, function ($eq) {
      return strtolower($eq['etat']) === 'disponible';
  });

  // Si l'adresse est formulaire.php?equipement=n, on pré-remplit le champ équipement avec l'id n si l'équipement est disponible
  $equipement_id = null;
  if (isset($_GET['equipement'])) {
      $equipement_id = (int)$_GET['equipement'];
      $equipement_trouve = false;
      foreach ($equipements_disponibles as $eq) {
          if ((int)$eq['id'] === $equipement_id) {
              $equipement_trouve = true;
              break;
          }
      }
      if (!$equipement_trouve) {
          $equipement_id = null; // Réinitialiser si l'équipement n'est pas disponible
      }
  }

  // Recuperation des valeurs précédemment saisies pour pré-remplir le formulaire en cas d'erreurs
  if (!empty($erreurs)) {
      $emprunteur = $_POST['emprunteur'] ?? '';
      $email = $_POST['email'] ?? '';
      $equipement = $_POST['equipement'] ?? '';
      $date_sortie = $_POST['date_sortie'] ?? '';
      $date_retour = $_POST['date_retour'] ?? '';
      $remarques = $_POST['remarques'] ?? '';
  }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h1 class="mb-3">Nouveau prêt</h1>
    <!-- Affichage des erreurs si elles existent -->
    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
    <!-- Formulaire de prêt avec valeur saisi si elles existent -->
    <form action="#" method="post">
      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= isset($emprunteur) ? e($emprunteur) : '' ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= isset($email) ? e($email) : '' ?>" required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <!-- Sélection des équipements disponibles avec gestion du pré-remplissage si l'URL contient ?equipement=n et equipement_id existe -->
        <select id="equipement" name="equipement" class="form-select" required>
          <option value="">-- Sélectionnez un équipement --</option>
          <?php foreach ($equipements_disponibles as $eq): ?>
            <option value="<?= e($eq['id']) ?>" <?= (isset($equipement) && $equipement == $eq['id']) || (isset($equipement_id) && $equipement_id == $eq['id']) ? 'selected' : '' ?>>
              <?= e($eq['reference']) ?> - <?= e($eq['designation']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row mb-3">
        <div class="col-md-6 mb-3 mb-md-0">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" id="date_sortie" name="date_sortie" class="form-control" value="<?= isset($date_sortie) ? e($date_sortie) : '' ?>" required>
        </div>
        <div class="col-md-6">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" id="date_retour" name="date_retour" class="form-control" value="<?= isset($date_retour) ? e($date_retour) : '' ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" class="form-control"><?= isset($remarques) ? e($remarques) : '' ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>

  <footer class="border-top py-3 mt-5 text-center text-body-secondary">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
