<p><a href="<?= url('/equipements') ?>">← Retour à la liste</a></p>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h1 class="mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
            <span class="badge <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
        </div>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-solid theme-primary" href="<?= url('/prets/nouveau', ['equipement' => $equipement['id']]) ?>">Emprunter</a>
        <?php endif; ?>
    </div>
</div>

<h2>Historique des prêts</h2>
<?php if (empty($prets)): ?>
    <p>Aucun prêt</p>
<?php else: ?>
    <ul>
        <?php foreach ($prets as $pret): ?>
            <li class="mb-2">
                <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                <?php if ($pret['date_retour_effective'] !== null): ?>
                    · Rendu le : <?= e($pret['date_retour_effective']) ?>
                <?php else: ?>
                    <form method="post" action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>">
                        <button type="submit" class="btn btn-sm btn-outline theme-primary">Enregistrer le retour</button>
                    </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>