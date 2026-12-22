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
            <p class="text-body-secondary mb-0">4 équipements · 2 disponibles</p>
          </div>
          <a class="btn btn-primary px-3 py-2 d-inline-flex gap-2 justify-content-center align-items-center" href="formulaire.php"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5v14"/></svg> Nouveau prêt</a>
        </div>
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
              <tr>
                <th scope="row" class="ps-4 fw-normal text-body-secondary font-monospace small d-none d-md-table-cell">VP-001</th>
                <td class="py-4 ps-2">
                  <div class="d-flex align-items-center gap-3">
                    <span class="d-none d-sm-inline-flex rounded-3 p-2 bg-primary-subtle text-primary-emphasis"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16q2 0 2 2v7q0 2-2 2H4q-2 0-2-2V9q0-2 2-2 M5 11h4m-4 3h3 M19 12.5a3 3 0 1 1-6 0 3 3 0 1 1 6 0 M6 18v2m12-2v2"/></svg></span>
                    <div><span class="fw-semibold">Vidéoprojecteur</span><small class="d-block d-md-none text-body-secondary font-monospace">VP-001</small></div>
                  </div>
                </td>
                <td class="px-1"><span class="badge rounded-pill px-2 py-2 bg-success-subtle text-success-emphasis"><span aria-hidden="true" class="text-success">●</span> Disponible</span></td>
                <td class="text-end pe-2 pe-sm-4"><a class="btn btn-sm btn-outline-primary px-sm-3" href="detail.php?ref=VP-001" aria-label="Voir la fiche de Vidéoprojecteur">Voir</a></td>
              </tr>
              <tr>
                <th scope="row" class="ps-4 fw-normal text-body-secondary font-monospace small d-none d-md-table-cell">PC-002</th>
                <td class="py-4 ps-2">
                  <div class="d-flex align-items-center gap-3">
                    <span class="d-none d-sm-inline-flex rounded-3 p-2 bg-primary-subtle text-primary-emphasis"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 17V5h16v12 M2 17h20l-2 3H4z"/></svg></span>
                    <div><span class="fw-semibold">Ordinateur portable</span><small class="d-block d-md-none text-body-secondary font-monospace">PC-002</small></div>
                  </div>
                </td>
                <td class="px-1"><span class="badge rounded-pill px-2 py-2 bg-warning-subtle text-warning-emphasis"><span aria-hidden="true" class="text-warning">●</span> Prêté</span></td>
                <td class="text-end pe-2 pe-sm-4"><a class="btn btn-sm btn-outline-primary px-sm-3" href="detail.php?ref=PC-002" aria-label="Voir la fiche de Ordinateur portable">Voir</a></td>
              </tr>
              <tr>
                <th scope="row" class="ps-4 fw-normal text-body-secondary font-monospace small d-none d-md-table-cell">AP-003</th>
                <td class="py-4 ps-2">
                  <div class="d-flex align-items-center gap-3">
                    <span class="d-none d-sm-inline-flex rounded-3 p-2 bg-primary-subtle text-primary-emphasis"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h4l2-3h6l2 3h4q1 0 1 1v11q0 1-1 1H3q-1 0-1-1V8q0-1 1-1 M16 13a4 4 0 1 1-8 0 4 4 0 1 1 8 0"/></svg></span>
                    <div><span class="fw-semibold">Appareil photo</span><small class="d-block d-md-none text-body-secondary font-monospace">AP-003</small></div>
                  </div>
                </td>
                <td class="px-1"><span class="badge rounded-pill px-2 py-2 bg-danger-subtle text-danger-emphasis"><span aria-hidden="true" class="text-danger">●</span> En panne</span></td>
                <td class="text-end pe-2 pe-sm-4"><a class="btn btn-sm btn-outline-primary px-sm-3" href="detail.php?ref=AP-003" aria-label="Voir la fiche de Appareil photo">Voir</a></td>
              </tr>
              <tr>
                <th scope="row" class="ps-4 fw-normal text-body-secondary font-monospace small d-none d-md-table-cell">TB-004</th>
                <td class="py-4 ps-2">
                  <div class="d-flex align-items-center gap-3">
                    <span class="d-none d-sm-inline-flex rounded-3 p-2 bg-primary-subtle text-primary-emphasis"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2h12q2 0 2 2v16q0 2-2 2H6q-2 0-2-2V4q0-2 2-2 M11 19h2"/></svg></span>
                    <div><span class="fw-semibold">Tablette</span><small class="d-block d-md-none text-body-secondary font-monospace">TB-004</small></div>
                  </div>
                </td>
                <td class="px-1"><span class="badge rounded-pill px-2 py-2 bg-success-subtle text-success-emphasis"><span aria-hidden="true" class="text-success">●</span> Disponible</span></td>
                <td class="text-end pe-2 pe-sm-4"><a class="btn btn-sm btn-outline-primary px-sm-3" href="detail.php?ref=TB-004" aria-label="Voir la fiche de Tablette">Voir</a></td>
              </tr>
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
