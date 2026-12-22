<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link active fw-semibold text-primary-emphasis" aria-current="page" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <main class="container flex-grow-1 py-4 py-md-5">
    <div class="row justify-content-center">
      <div class="col-lg-9 col-xl-8">
        <a class="link-secondary text-decoration-none small d-inline-flex align-items-center gap-2 mb-4" href="liste.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 12H4m7-7-7 7 7 7"/></svg> Retour à la liste</a>
        <h1 class="fw-bold mb-4">Nouveau prêt</h1>
        <form action="#" method="post" class="bg-body rounded-4 border shadow-sm p-3 p-sm-4">
          <fieldset>
            <legend class="fs-5 fw-semibold mb-3">Emprunteur</legend>
            <div class="mb-3">
              <label class="form-label" for="emprunteur">Nom de l’emprunteur</label>
              <input class="form-control" type="text" id="emprunteur" name="emprunteur" autocomplete="name" required>
            </div>
            <div>
              <label class="form-label" for="email">E-mail</label>
              <input class="form-control" type="email" id="email" name="email" autocomplete="email" required>
            </div>
          </fieldset>
          <hr class="my-4">
          <fieldset>
            <legend class="fs-5 fw-semibold mb-3">Matériel et dates</legend>
            <div class="mb-3">
              <label class="form-label" for="equipement">Équipement</label>
              <select class="form-select" id="equipement" name="equipement" required>
                <option value="">Choisir un équipement disponible</option>
                <option value="VP-001">Vidéoprojecteur · VP-001</option>
                <option value="PC-002" disabled>Ordinateur portable · PC-002 (Prêté)</option>
                <option value="AP-003" disabled>Appareil photo · AP-003 (En panne)</option>
                <option value="TB-004">Tablette · TB-004</option>
              </select>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label" for="date_sortie">Date de sortie</label>
                <input class="form-control" type="date" id="date_sortie" name="date_sortie" required>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="date_retour">Retour prévu</label>
                <input class="form-control" type="date" id="date_retour" name="date_retour" required>
              </div>
            </div>
            <label class="form-label" for="remarques">Remarques <span class="text-body-secondary">(facultatif)</span></label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
          </fieldset>
          <div class="d-grid d-sm-flex justify-content-sm-end mt-4">
            <button class="btn btn-primary px-4 py-2" type="submit">Enregistrer le prêt</button>
          </div>
          <p id="message" class="alert alert-success mt-3 mb-0" role="status" hidden>Formulaire valide. Dans cette démonstration, aucune donnée n’est enregistrée.</p>
        </form>
      </div>
    </div>
  </main>
  <footer class="border-top text-center text-body-secondary small py-4">© 2026 ITUniversity</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/formulaire.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
