<?php 
require_once __DIR__ . '/src/db.php';
require_once __DIR__ . '/src/helpers.php';

$pdo = connecter();

$equipement_id = $_GET['id'] ?? null;
$equipement_id = filter_var($equipement_id, FILTER_VALIDATE_INT);

$stmt_eq = $pdo->prepare("SELECT * FROM equipements WHERE id = ?");
$stmt_eq->execute([$equipement_id]);
$equipement = $stmt_eq->fetch();

if (empty($equipement)) {
    http_response_code(404);
}

$stmt_history = $pdo->prepare("SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC");
$stmt_history->execute([$equipement_id]);
$historyEmprunts = $stmt_history->fetchAll();


$couleurs = [
    'Disponible' => 'theme-success',
    'Prêté'      => 'theme-warning',
    'En panne'   => 'theme-danger',
];

?>
<?php
$title = !empty($equipement) ? $equipement['reference'] . ' | ' . $equipement['designation'] : "L'equipement n'existe pas";
$description = "Informations sur un appareil et ses emprunts.";
$activePage = "detail.php";
?>
<?php include __DIR__ . '/inc/header.php'; ?>

    <main class="container my-4">
        <p><a href="liste.php">← Retour à la liste</a></p>

        <?php if (empty($equipement)): ?>
            <h1>L'equipement n'existe pas</h1>
        <?php else: ?>
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h1 class="mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
                        <span class="badge <?= $couleurs[$equipement['etat']] ?? 'theme-secondary' ?>"><?= e($equipement['etat']) ?></span>
                    </div>
                    <?php if ($equipement['etat'] == 'Disponible'): ?>
                        <a class="btn btn-solid theme-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
                    <?php endif; ?>
                </div>
            </div>

            <h2>Historique des prêts</h2>
            <?php if (!empty($historyEmprunts)): ?>
                <ul>
                    <?php foreach ($historyEmprunts as $emp): ?>
                        <li><?= e($emp['emprunteur']) ?> · <?= e($emp['date_sortie']) ?> → <?= e($emp['date_retour_prevue']) ?><?= $emp['date_retour_effective'] != null ? ' · Rendu le: '. e($emp['date_retour_effective']) : null ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Aucun pret</p>
            <?php endif; ?>
        <?php endif; ?>
    </main>

<?php include __DIR__ . '/inc/footer.php'; ?>
