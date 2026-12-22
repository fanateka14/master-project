<?php
declare(strict_types=1);
require __DIR__ . '/inc/db.php';

if (!is_file(DB_FILE)) {
    http_response_code(503);
    exit('Base absente. Lancez php init.php une fois depuis le dossier seance-02.');
}

$pdo = connecter();

function champ(array $source, string $cle): string
{
    $valeur = $source[$cle] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

$q = champ($_GET, 'q');
$etat = champ($_GET, 'etat');
$etats = ['Disponible', 'Prêté', 'En panne'];
if (!in_array($etat, $etats, true)) {
    $etat = '';
}

$sql = 'SELECT id, reference, designation, etat FROM equipements WHERE 1 = 1';
$parametres = [];
if ($q !== '') {
    // instr recherche le texte littéral, y compris les caractères % et _.
    $sql .= ' AND instr(lower(designation), lower(:q)) > 0';
    $parametres['q'] = $q;
}
if ($etat !== '') {
    $sql .= ' AND etat = :etat';
    $parametres['etat'] = $etat;
}
$sql .= ' ORDER BY reference';
$requete = $pdo->prepare($sql);
$requete->execute($parametres);
$equipements = $requete->fetchAll();
$total = count($equipements);
$disponibles = 0;
foreach ($equipements as $eq) {
    if ($eq['etat'] === 'Disponible') {
        $disponibles++;
    }
}

// Les deux premières lettres de la référence déterminent le pictogramme.
$icones = [
    'VP' => 'M4 7h16q2 0 2 2v7q0 2-2 2H4q-2 0-2-2V9q0-2 2-2 M5 11h4m-4 3h3 M19 12.5a3 3 0 1 1-6 0 3 3 0 1 1 6 0 M6 18v2m12-2v2',
    'PC' => 'M4 17V5h16v12 M2 17h20l-2 3H4z',
    'CA' => 'M3 7h4l2-3h6l2 3h4q1 0 1 1v11q0 1-1 1H3q-1 0-1-1V8q0-1 1-1 M16 13a4 4 0 1 1-8 0 4 4 0 1 1 8 0',
    'RP' => 'M5 5h14v14H5z M9 9h6v6H9z M9 2v3m6-3v3M9 19v3m6-3v3M2 9h3m-3 6h3m14-6h3m-3 6h3',
];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link active fw-semibold text-primary-emphasis" aria-current="page" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <main class="container flex-grow-1 py-4 py-md-5">
    <div class="row justify-content-center">
      <div class="col-xl-10">
        <div class="d-flex align-items-sm-center justify-content-between flex-column flex-sm-row gap-3 mb-4">
          <div>
            <h1 class="fw-bold mb-1">Équipements</h1>
            <p class="text-body-secondary mb-0"><?= $total ?> équipement<?= $total > 1 ? 's' : '' ?> · <?= $disponibles ?> disponible<?= $disponibles > 1 ? 's' : '' ?></p>
          </div>
          <a class="btn btn-primary px-3 py-2 d-inline-flex gap-2 justify-content-center align-items-center" href="formulaire.php"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5v14"/></svg> Nouveau prêt</a>
        </div>
        <form action="liste.php" method="get" class="row g-2 align-items-end mb-4">
          <div class="col-md">
            <label for="q" class="form-label">Désignation</label>
            <input class="form-control" type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Rechercher du matériel">
          </div>
          <div class="col-md-3">
            <label for="etat" class="form-label">État</label>
            <select class="form-select" id="etat" name="etat">
              <option value="">Tous les états</option>
              <?php foreach ($etats as $choix): ?>
                <option value="<?= e($choix) ?>" <?= $etat === $choix ? 'selected' : '' ?>><?= e($choix) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-auto d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit">Rechercher</button>
            <a href="liste.php" class="btn btn-outline-secondary">Effacer</a>
          </div>
        </form>
        <div class="table-responsive border rounded-4 shadow-sm overflow-y-hidden">
          <table class="table table-hover table-striped align-middle mb-0">
            <caption class="visually-hidden">Liste du matériel et disponibilité</caption>
            <thead class="small table-primary">
              <tr>
                <th scope="col" class="ps-4 py-3 d-none d-md-table-cell">Référence</th>
                <th scope="col" class="py-3">Désignation</th>
                <th scope="col" class="px-1 py-3">État</th>
                <th scope="col" class="text-end pe-2 pe-sm-4 py-3">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($total === 0): ?>
                <tr>
                  <td class="text-center py-4 text-body-secondary" colspan="4">Aucun équipement</td>
                </tr>
              <?php endif; ?>

              <?php foreach ($equipements as $eq): ?>
                <?php
                $couleur = match ($eq['etat']) {
                    'Disponible' => 'success',
                    'Prêté' => 'warning',
                    'En panne' => 'danger',
                    default => 'secondary',
                };
                $type = substr($eq['reference'], 0, 2);
                $icone = $icones[$type] ?? 'M4 4h16v16H4z M8 12h8';
                ?>
                <tr>
                  <td class="ps-4 font-monospace small text-body-secondary d-none d-md-table-cell">
                    <?= e($eq['reference']) ?>
                  </td>
                  <th scope="row" class="py-4 ps-2 fw-semibold">
                    <div class="d-flex align-items-center gap-3">
                      <span class="d-none d-sm-inline-flex rounded-3 p-2 bg-primary-subtle text-primary-emphasis">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                          <path d="<?= e($icone) ?>"/>
                        </svg>
                      </span>
                      <div class="text-break">
                        <?= e($eq['designation']) ?>
                        <small class="d-block d-md-none text-body-secondary fw-normal font-monospace">
                          <?= e($eq['reference']) ?>
                        </small>
                      </div>
                    </div>
                  </th>
                  <td class="px-1">
                    <span class="badge rounded-pill p-2 bg-<?= $couleur ?>-subtle text-<?= $couleur ?>-emphasis">
                      <span aria-hidden="true" class="text-<?= $couleur ?>">●</span>
                      <?= e($eq['etat']) ?>
                    </span>
                  </td>
                  <td class="text-end pe-2 pe-sm-4">
                    <a class="btn btn-sm btn-outline-primary px-sm-3" href="detail.php?id=<?= (int) $eq['id'] ?>"
                       aria-label="Voir la fiche de <?= e($eq['designation']) ?>">Voir</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
  <footer class="border-top text-center text-body-secondary small py-4">© 2026 ITUniversity</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script src="js/theme.js"></script>
</body>
</html>
