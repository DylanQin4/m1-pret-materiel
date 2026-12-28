<?php 
require_once __DIR__ . '/src/db.php';
require_once __DIR__ . '/src/helpers.php';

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

<?php
$title = "Nouveau prêt | Prêt de matériel";
$description = "Formulaire pour emprunter un appareil.";
$activePage = "formulaire.php";
?>
<?php include __DIR__ . '/inc/header.php'; ?>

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

<?php include __DIR__ . '/inc/footer.php'; ?>
