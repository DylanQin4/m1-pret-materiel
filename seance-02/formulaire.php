<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Formulaire pour emprunter un appareil.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link href="css/style.css" rel="stylesheet">
    <title>Nouveau prêt | Prêt de matériel</title>
</head>
<body>
    <nav class="navbar md:navbar-expand border-bottom">
        <div class="container">
            <a class="navbar-brand" href="index.php">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#menu" aria-controls="menu" aria-label="Ouvrir la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <dialog class="md:drawer drawer-end" id="menu" aria-labelledby="menu-titre">
                <div class="drawer-header">
                    <h2 class="drawer-title" id="menu-titre">Menu</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Fermer"></button>
                </div>
                <div class="drawer-body">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a></li>
                    </ul>
                </div>
            </dialog>
        </div>
    </nav>

    <main class="container my-4">
        <h1 class="mb-4">Nouveau prêt</h1>
        <form action="#" method="post">
            <div class="mb-3">
                <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
                <input class="form-control" type="text" id="emprunteur" name="emprunteur" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <input class="form-control" type="email" id="email" name="email" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="equipement">Équipement</label>
                <select class="form-control" id="equipement" name="equipement">
                    <option value="VP-001">Vidéo projecteur</option>
                    <option value="VP-002">Analyseurs de sang</option>
                    <option value="VP-003">Microscopes</option>
                    <option value="VP-004">Appareils de culture cellulaire</option>
                </select>
            </div>

            <div class="row g-3 mb-3">
                <div class="md:col-6">
                    <label class="form-label" for="date_sortie">Date de sortie</label>
                    <input class="form-control" type="date" id="date_sortie" name="date_sortie" required>
                </div>
                <div class="md:col-6">
                    <label class="form-label" for="date_retour">Retour prévu</label>
                    <input class="form-control" type="date" id="date_retour" name="date_retour" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="remarques">Remarques</label>
                <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
            </div>

            <button class="btn btn-solid theme-primary" type="submit">Enregistrer le prêt</button>
        </form>
    </main>

  <footer class="container border-top py-3 mt-4 text-center text-sm fg-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</body>
</html>
