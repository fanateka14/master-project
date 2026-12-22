<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php if ($actif === 'accueil'): ?>
    <meta http-equiv="refresh" content="0; url=liste.php">
  <?php endif; ?>
  <title><?= e($titre) ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary d-flex flex-column min-vh-100">
  <header class="bg-body border-bottom">
    <nav class="navbar navbar-expand-md py-3" aria-label="Navigation principale">
      <div class="container">
        <a class="navbar-brand fw-bold fs-5 d-flex align-items-center gap-2 me-0" href="index.php">
          <span class="bg-primary text-white rounded-3 p-2 d-inline-flex"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7l9-5 9 5v10l-9 5-9-5z M3 7l9 5 9-5 M12 12v10 M7.5 4.5l9 5"/></svg></span>
          Prêt de matériel
        </a>
        <div class="d-flex gap-2 ms-auto order-md-last align-items-center">
          <button class="btn btn-outline-secondary rounded-circle d-inline-flex p-2" id="theme" type="button" aria-label="Mode sombre" title="Mode sombre" aria-pressed="false"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.6 14a9 9 0 0 1-10.7-11 9.2 9.2 0 1 0 10.7 11z"/></svg></button>
          <button type="button" class="navbar-toggler border-0 px-1" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Afficher ou masquer la navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
        </div>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto me-md-4 gap-md-3">
            <li class="nav-item">
              <a href="liste.php" class="nav-link<?= in_array($actif, ['liste', 'detail'], true) ? ' active fw-semibold text-primary-emphasis' : '' ?>"
                 <?= $actif === 'liste' ? 'aria-current="page"' : ($actif === 'detail' ? 'aria-current="location"' : '') ?>>Équipements</a>
            </li>
            <li class="nav-item">
              <a href="formulaire.php" class="nav-link<?= $actif === 'formulaire' ? ' active fw-semibold text-primary-emphasis' : '' ?>"
                 <?= $actif === 'formulaire' ? 'aria-current="page"' : '' ?>>Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
