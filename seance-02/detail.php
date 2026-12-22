<?php
declare(strict_types=1);
require __DIR__ . '/inc/db.php';

date_default_timezone_set('Indian/Antananarivo');
session_name("PRETSEANCE02");
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

if (!is_file(DB_FILE)) {
    http_response_code(503);
    exit('Base absente. Exécutez php init.php dans le dossier seance-02.');
}
$pdo = connecter();

function dateFr(string $iso): string
{
    return implode('/', array_reverse(explode('-', $iso)));
}


// Le paramètre id doit être un entier strictement positif.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$eq = false;
$prets = [];
if ($id !== false && $id !== null) {
    $requete = $pdo->prepare('SELECT id, reference, designation, etat FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $eq = $requete->fetch();
}

if (!$eq) {
    http_response_code(404);
    $titre = 'Équipement introuvable';
} else {
    $titre = $eq['designation'];
    $couleur = match ($eq['etat']) {
        'Disponible' => 'success',
        'Prêté' => 'warning',
        'En panne' => 'danger',
        default => 'secondary',
    };

    $historique = $pdo->prepare('SELECT emprunteur, date_sortie, date_retour_prevue,
        date_retour_effective, remarques FROM prets
        WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $historique->execute([$id]);
    $prets = $historique->fetchAll();
}

// Le message n’apparaît qu’une fois après l’enregistrement.
$confirmation = $eq && ($_SESSION['pret_confirme'] ?? null) === $id;
unset($_SESSION['pret_confirme']);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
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
            <li class="nav-item"><a class="nav-link active fw-semibold text-primary-emphasis" aria-current="location" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <main class="container flex-grow-1 py-4 py-md-5">
    <div class="row justify-content-center">
      <div class="col-lg-9 col-xl-8">
        <a class="link-secondary text-decoration-none small d-inline-flex align-items-center gap-2 mb-4" href="liste.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 12H4m7-7-7 7 7 7"/></svg> Retour à la liste</a>
        <?php if (!$eq): ?>
          <h1 class="fw-bold mb-3">Équipement introuvable</h1>
          <p class="alert alert-warning">L’identifiant est absent, invalide ou inconnu.</p>
        <?php else: ?>
          <?php if ($confirmation): ?>
            <p class="alert alert-success" role="status">Le prêt a été enregistré.</p>
          <?php endif; ?>
          <div class="card rounded-4 shadow-sm my-4">
            <div class="card-body p-4">
              <div class="d-flex justify-content-between align-items-center">
                <span class="font-monospace text-body-secondary"><?= e($eq['reference']) ?></span>
                <span class="badge rounded-pill p-2 bg-<?= $couleur ?>-subtle text-<?= $couleur ?>-emphasis">
                  <span class="text-<?= $couleur ?>" aria-hidden="true">●</span> <?= e($eq['etat']) ?>
                </span>
              </div>
              <h1 class="fw-bold mt-2 mb-3 text-break"><?= e($eq['designation']) ?></h1>
              <?php if ($eq['etat'] === 'Disponible'): ?>
                <a class="btn btn-primary px-4" href="formulaire.php?equipement=<?= $id ?>">Emprunter</a>
              <?php else: ?>
                <p class="text-body-secondary mb-0">Cet équipement est indisponible pour le moment.</p>
              <?php endif; ?>
            </div>
          </div>
          <section class="border bg-body rounded-4 p-4">
            <h2 class="fs-5 fw-semibold mb-3">Historique des prêts</h2>
            <?php if (!$prets): ?>
              <p class="text-body-secondary mb-0">Aucun prêt enregistré.</p>
            <?php endif; ?>
            <ul class="list-group list-group-flush">
              <?php foreach ($prets as $pret): ?>
                <li class="list-group-item px-0 py-3">
                  <div class="d-flex justify-content-between gap-3 flex-wrap align-items-center">
                    <strong class="text-break"><?= e($pret['emprunteur']) ?></strong>
                    <?php if ($pret['date_retour_effective'] !== null): ?>
                      <span class="text-success-emphasis">Rendu le <?= e(dateFr($pret['date_retour_effective'])) ?></span>
                    <?php else: ?>
                      <span class="badge text-bg-warning">En cours</span>
                    <?php endif; ?>
                  </div>
                  <p class="my-2 small text-body-secondary">
                    Sortie le <?= e(dateFr($pret['date_sortie'])) ?> · Retour prévu le <?= e(dateFr($pret['date_retour_prevue'])) ?>
                  </p>
                  <?php if ($pret['remarques'] !== null && $pret['remarques'] !== ''): ?>
                    <p class="text-break mb-1"><?= nl2br(e($pret['remarques'])) ?></p>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endif; ?>
      </div>
    </div>
  </main>
  <footer class="border-top text-center text-body-secondary small py-4">© 2026 ITUniversity</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
