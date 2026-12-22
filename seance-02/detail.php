<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Fiche équipement | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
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
        <h1 class="visually-hidden">Fiche équipement</h1>
        <article id="VP-001">
          <div class="card rounded-4 shadow-sm mb-4">
            <div class="card-body d-flex flex-column flex-sm-row gap-4 p-4">
              <div class="bg-primary-subtle text-primary-emphasis rounded-4 d-flex justify-content-center align-items-center p-4"><svg width="84" height="84" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16q2 0 2 2v7q0 2-2 2H4q-2 0-2-2V9q0-2 2-2 M5 11h4m-4 3h3 M19 12.5a3 3 0 1 1-6 0 3 3 0 1 1 6 0 M6 18v2m12-2v2"/></svg></div>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="font-monospace text-body-secondary">VP-001</span>
                  <span class="badge rounded-pill px-2 py-2 bg-success-subtle text-success-emphasis"><span aria-hidden="true" class="text-success">●</span> Disponible</span>
                </div>
                <h2 class="fw-bold mt-2 mb-3">Vidéoprojecteur</h2>
                <p class="d-flex gap-2 align-items-center mb-4 text-body-secondary"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 12-7 12S5 15 5 10a7 7 0 1 1 14 0 M14.5 10a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0"/></svg> Salle B12 · Achat en 2023</p>
                <a class="btn btn-primary py-2 px-4" href="formulaire.php?ref=VP-001">Emprunter</a>
              </div>
            </div>
          </div>
          <section class="border bg-body rounded-4 p-4">
            <h3 class="fs-5 fw-semibold mb-3">Historique des prêts</h3>
            <ul class="list-group list-group-flush">
              <li class="list-group-item py-3 px-0 d-flex justify-content-between"><strong>Rakoto</strong> <span>12/11 → 14/11</span></li>
              <li class="list-group-item py-3 px-0 d-flex justify-content-between"><strong>Rasoa</strong> <span>03/11 → 05/11</span></li>
            </ul>
          </section>
        </article>
        <article id="PC-002" hidden>
          <div class="card rounded-4 shadow-sm mb-4">
            <div class="card-body d-flex flex-column flex-sm-row gap-4 p-4">
              <div class="bg-primary-subtle text-primary-emphasis rounded-4 d-flex justify-content-center align-items-center p-4"><svg width="84" height="84" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 17V5h16v12 M2 17h20l-2 3H4z"/></svg></div>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="font-monospace text-body-secondary">PC-002</span>
                  <span class="badge rounded-pill px-2 py-2 bg-warning-subtle text-warning-emphasis"><span aria-hidden="true" class="text-warning">●</span> Prêté</span>
                </div>
                <h2 class="fw-bold mt-2 mb-3">Ordinateur portable</h2>
                <p class="d-flex gap-2 align-items-center mb-4 text-body-secondary"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 12-7 12S5 15 5 10a7 7 0 1 1 14 0 M14.5 10a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0"/></svg> Salle A05 · Achat en 2024</p>
                <p class="text-body-secondary mb-0">Cet équipement est indisponible pour le moment.</p>
              </div>
            </div>
          </div>
          <section class="border bg-body rounded-4 p-4">
            <h3 class="fs-5 fw-semibold mb-3">Historique des prêts</h3>
            <p class="mb-0 text-body-secondary">Un prêt est en cours.</p>
          </section>
        </article>
        <article id="AP-003" hidden>
          <div class="card rounded-4 shadow-sm mb-4">
            <div class="card-body d-flex flex-column flex-sm-row gap-4 p-4">
              <div class="bg-primary-subtle text-primary-emphasis rounded-4 d-flex justify-content-center align-items-center p-4"><svg width="84" height="84" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h4l2-3h6l2 3h4q1 0 1 1v11q0 1-1 1H3q-1 0-1-1V8q0-1 1-1 M16 13a4 4 0 1 1-8 0 4 4 0 1 1 8 0"/></svg></div>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="font-monospace text-body-secondary">AP-003</span>
                  <span class="badge rounded-pill px-2 py-2 bg-danger-subtle text-danger-emphasis"><span aria-hidden="true" class="text-danger">●</span> En panne</span>
                </div>
                <h2 class="fw-bold mt-2 mb-3">Appareil photo</h2>
                <p class="d-flex gap-2 align-items-center mb-4 text-body-secondary"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 12-7 12S5 15 5 10a7 7 0 1 1 14 0 M14.5 10a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0"/></svg> Salle B04 · Achat en 2022</p>
                <p class="text-body-secondary mb-0">Cet équipement est indisponible pour le moment.</p>
              </div>
            </div>
          </div>
          <section class="border bg-body rounded-4 p-4">
            <h3 class="fs-5 fw-semibold mb-3">Historique des prêts</h3>
            <p class="mb-0 text-body-secondary">Aucun prêt renseigné.</p>
          </section>
        </article>
        <article id="TB-004" hidden>
          <div class="card rounded-4 shadow-sm mb-4">
            <div class="card-body d-flex flex-column flex-sm-row gap-4 p-4">
              <div class="bg-primary-subtle text-primary-emphasis rounded-4 d-flex justify-content-center align-items-center p-4"><svg width="84" height="84" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2h12q2 0 2 2v16q0 2-2 2H6q-2 0-2-2V4q0-2 2-2 M11 19h2"/></svg></div>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="font-monospace text-body-secondary">TB-004</span>
                  <span class="badge rounded-pill px-2 py-2 bg-success-subtle text-success-emphasis"><span aria-hidden="true" class="text-success">●</span> Disponible</span>
                </div>
                <h2 class="fw-bold mt-2 mb-3">Tablette</h2>
                <p class="d-flex gap-2 align-items-center mb-4 text-body-secondary"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 12-7 12S5 15 5 10a7 7 0 1 1 14 0 M14.5 10a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0"/></svg> Salle A12 · Achat en 2025</p>
                <a class="btn btn-primary py-2 px-4" href="formulaire.php?ref=TB-004">Emprunter</a>
              </div>
            </div>
          </div>
          <section class="border bg-body rounded-4 p-4">
            <h3 class="fs-5 fw-semibold mb-3">Historique des prêts</h3>
            <p class="mb-0 text-body-secondary">Aucun prêt renseigné.</p>
          </section>
        </article>
      </div>
    </div>
  </main>
  <footer class="border-top text-center text-body-secondary small py-4">© 2026 ITUniversity</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/detail.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
