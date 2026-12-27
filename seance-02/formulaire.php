<?php 
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query("SELECT * FROM equipements WHERE etat='Disponible' ORDER BY reference")->fetchAll();

$equipement_id = $_GET['equipement'] ?? null;

$emprunteurErr = $emailErr = $dateSortieErr = $dateRetourErr = $equipementErr = $savingErr = "";
$emprunteur = $email = $dateSortie = $dateRetour = $equipement = $remarques = "";
$formValid = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isValid = true;

    // Validate Name
    if (empty(trim($_POST["emprunteur"] ?? ''))) {
        $emprunteurErr = "Votre nom est requis";
        $isValid = false;
    } else {
        $emprunteur = trim($_POST["emprunteur"] ?? '');
        if (!preg_match("/^[\p{L}' -]*$/u", $emprunteur)) {
            $emprunteurErr = "Seulement les lettres et l'espace sont autorises";
            $isValid = false;
        }
    }

    // Validate Email
    if (empty($_POST["email"])) {
        $emailErr = "Votre email est requis";
        $isValid = false;
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Format d'email invalide";
            $isValid = false;
        }
    }

    // Validate DateSortie
    if (empty($_POST["date_sortie"])) {
        $dateSortieErr = "La date de sortie est requise";
        $isValid = false;
    } else {
        $dateSortie = trim($_POST["date_sortie"]);
        if (!isValidDateString($dateSortie)) {
            $dateSortieErr = "Date de sortie invalide";
            $isValid = false;
        }
    }

    // Validate DateRetour
    if (empty($_POST["date_retour"])) {
        $dateRetourErr = "La date de retour est requise";
        $isValid = false;
    } else {
        $dateRetour = trim($_POST["date_retour"]);
        if (!isValidDateString($dateRetour)) {
            $dateRetourErr = "Date de retour invalide";
            $isValid = false;
        } else if ($dateSortieErr == "" && strtotime($dateSortie) > strtotime($dateRetour)) {
            $dateRetourErr = "Date de retour prevue ne doit pas etre antérieur à la date de sortie";
            $isValid = false;
        }
    }

    // Equipement really disponible
    if (empty($_POST["equipement_id"])) {
        $equipementErr = "L'equipement est requis";
        $isValid = false;
    } else {
        $equipement = trim($_POST["equipement_id"]);
        $equipement = filter_var($equipement ?? null, FILTER_VALIDATE_INT);
        if ($equipement === false || !isDisponibleEquipement($equipement, $pdo)) {
            $equipementErr = "L'equipement n'est pas disponible";
            $isValid = false;
        }
    }

    $remarques = trim($_POST['remarques'] ?? '');

    $formValid = $isValid;

    if ($formValid) {
        try {
            $pdo->beginTransaction();

            // Insert pret
            $stmt_pret = $pdo->prepare("INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?);");
            $stmt_pret->execute([$equipement, $emprunteur, $email, $dateSortie, $dateRetour, $remarques]);

            // Update etat
            $stmt_etat = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $stmt_etat->execute([$equipement]);

            $pdo->commit();
            header('Location: detail.php?id=' . $equipement);
            exit;
        } catch (\Throwable $th) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $formValid = false;
            $savingErr = "Une erreur est survenue, reessayez plus tard";
        }
    }
}

function isValidDateString($dateString) {
    $date = DateTime::createFromformat('Y-m-d', $dateString);
    if ($date !== false && $date->format('Y-m-d') === $dateString) {
        return true;
    }
    return false;
}

function isDisponibleEquipement($equipement_id, $pdo) {
    $stmt = $pdo->prepare("SELECT 1 FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$equipement_id]);

    return $stmt->fetchColumn() !== false;
}

?>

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
        <?php if (count($equipements) > 0): ?> 
            <h1 class="mb-4">Nouveau prêt</h1>
            <form action="/formulaire.php" method="post">
                <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && !$formValid): ?>
                    <div class="alert theme-danger" role="alert">
                        <ul>
                            <?= $savingErr ? "<li>$savingErr</li>" : null ?>
                            <?= $emprunteurErr ? "<li>$emprunteurErr</li>" : null ?>
                            <?= $emailErr ? "<li>$emailErr</li>" : null ?>
                            <?= $equipementErr ? "<li>$equipementErr</li>" : null ?>
                            <?= $dateSortieErr ? "<li>$dateSortieErr</li>" : null ?>
                            <?= $dateRetourErr ? "<li>$dateRetourErr</li>" : null ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
                    <input value="<?= e($emprunteur) ?>" class="form-control" type="text" id="emprunteur" name="emprunteur" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">E-mail</label>
                    <input value="<?= e($email) ?>" class="form-control" type="email" id="email" name="email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="equipement">Équipement</label>
                    <select class="form-control" id="equipement" name="equipement_id" required>
                        <option value="">-- Choisir un equipement --</option>
                        <?php foreach ($equipements as $eq): ?>
                            <option value="<?= e($eq['id']) ?>" <?= ($equipement_id == $eq['id'] && $equipement == '') || $equipement == $eq['id'] ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="md:col-6">
                        <label class="form-label" for="date_sortie">Date de sortie</label>
                        <input value="<?= e($dateSortie) ?>" class="form-control" type="date" id="date_sortie" name="date_sortie" required>
                    </div>
                    <div class="md:col-6">
                        <label class="form-label" for="date_retour">Retour prévu</label>
                        <input value="<?= e($dateRetour) ?>" class="form-control" type="date" id="date_retour" name="date_retour" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="remarques">Remarques</label>
                    <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
                </div>

                <button class="btn btn-solid theme-primary" type="submit">Enregistrer le prêt</button>
            </form>
        <?php else: ?>
            <div>
                Aucun equipement Disponible
                <button type="button" class="btn-outline theme-secondary" onclick="window.location.reload()">Actualiser</button>
            </div>
        <?php endif; ?>

    </main>

  <footer class="container border-top py-3 mt-4 text-center text-sm fg-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</body>
</html>
