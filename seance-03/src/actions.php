<?php
function action_accueil(): void {
    vue('accueil');
}

function action_liste(): void {
    $recherche = $_GET['q'] ?? '';
    $etat = $_GET['etat'] ?? '';
    $etats = ['Disponible', 'Prêté', 'En panne'];

    if (!in_array($etat, $etats, true)) {
        $etat = '';
    }

    $conditions = [];
    $params = [];

    if ($recherche !== '') {
        $conditions[] = 'designation LIKE ?';
        $params[] = '%' . $recherche . '%';
    }
    if ($etat !== '') {
        $conditions[] = 'etat = ?';
        $params[] = $etat;
    }

    $sql = 'SELECT * FROM equipements';
    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY reference';

    $stmt = connecter()->prepare($sql);
    $stmt->execute($params);

    vue('liste', [
        'equipements' => $stmt->fetchAll(),
        'recherche'   => $recherche,
        'etat'        => $etat,
        'etats'       => $etats,
        'filtre'      => $conditions !== [],
    ], 'Équipements | ' . NOM_APPLICATION);
}

function action_detail(int $id): void {
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        erreur(404, "L'équipement n'existe pas.");
    }

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$id]);

    vue('detail', [
        'equipement' => $equipement,
        'prets'      => $stmt->fetchAll(),
    ], $equipement['reference'] . ' | ' . $equipement['designation']);
}

function action_formulaire(): void {
    $id = filter_input(INPUT_GET, 'equipement', FILTER_VALIDATE_INT);
    afficher_formulaire(['equipement_id' => (string) $id]);
}

function action_enregistrer(): void {
    $valeurs = [];
    foreach (['emprunteur', 'email', 'equipement_id', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
        $valeur = $_POST[$champ] ?? '';
        $valeurs[$champ] = is_string($valeur) ? trim($valeur) : '';
    }

    $erreurs = valider_pret($valeurs);
    if ($erreurs) {
        http_response_code(422);
        afficher_formulaire($valeurs, $erreurs);
        return;
    }

    $equipement_id = (int) $valeurs['equipement_id'];
    $pdo = connecter();

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $equipement_id, $valeurs['emprunteur'], $valeurs['email'],
            $valeurs['date_sortie'], $valeurs['date_retour'], $valeurs['remarques'],
        ]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $stmt->execute([$equipement_id]);

        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($exception->getMessage());
        http_response_code(500);
        afficher_formulaire($valeurs, ['Une erreur est survenue, réessayez plus tard']);
        return;
    }

    rediriger('/equipements/' . $equipement_id);
}

function afficher_formulaire(array $valeurs, array $erreurs = []): void {
    $defauts = [
        'emprunteur' => '', 'email' => '', 'equipement_id' => '',
        'date_sortie' => '', 'date_retour' => '', 'remarques' => '',
    ];

    $equipements = connecter()
        ->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
        ->fetchAll();

    vue('formulaire', [
        'equipements' => $equipements,
        'valeurs'     => array_merge($defauts, $valeurs),
        'erreurs'     => $erreurs,
    ], 'Nouveau prêt | ' . NOM_APPLICATION);
}

function valider_pret(array $valeurs): array {
    $erreurs = [];

    if ($valeurs['emprunteur'] === '') {
        $erreurs['emprunteur'] = 'Votre nom est requis';
    } elseif (!preg_match("/^[\p{L}' -]*$/u", $valeurs['emprunteur'])) {
        $erreurs['emprunteur'] = "Seuls les lettres, les espaces, les tirets et les apostrophes sont autorisés";
    }

    if ($valeurs['email'] === '') {
        $erreurs['email'] = 'Votre email est requis';
    } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Format d'email invalide";
    }

    if ($valeurs['equipement_id'] === '') {
        $erreurs['equipement_id'] = "L'équipement est requis";
    } else {
        $id = filter_var($valeurs['equipement_id'], FILTER_VALIDATE_INT);
        if ($id === false || !est_disponible($id)) {
            $erreurs['equipement_id'] = "L'équipement n'est pas disponible";
        }
    }

    if ($valeurs['date_sortie'] === '') {
        $erreurs['date_sortie'] = 'La date de sortie est requise';
    } elseif (!est_date_valide($valeurs['date_sortie'])) {
        $erreurs['date_sortie'] = 'Date de sortie invalide';
    }

    if ($valeurs['date_retour'] === '') {
        $erreurs['date_retour'] = 'La date de retour est requise';
    } elseif (!est_date_valide($valeurs['date_retour'])) {
        $erreurs['date_retour'] = 'Date de retour invalide';
    } elseif (!isset($erreurs['date_sortie']) && $valeurs['date_sortie'] > $valeurs['date_retour']) {
        $erreurs['date_retour'] = 'La date de retour prévue ne doit pas être antérieure à la date de sortie';
    }

    return $erreurs;
}

function est_date_valide(string $texte): bool {
    $date = DateTime::createFromFormat('Y-m-d', $texte);
    return $date !== false && $date->format('Y-m-d') === $texte;
}

function est_disponible(int $id): bool {
    $stmt = connecter()->prepare("SELECT 1 FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$id]);
    return $stmt->fetchColumn() !== false;
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();

    if ($pret === false) {
        erreur(404, "Ce prêt n'existe pas.");
    }

    if ($pret['date_retour_effective'] === null) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
            $stmt->execute([date('Y-m-d'), $id]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ? AND etat = 'Prêté'");
            $stmt->execute([$pret['equipement_id']]);

            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($exception->getMessage());
            erreur(500, "Le retour n'a pas pu être enregistré.");
        }
    }

    rediriger('/equipements/' . $pret['equipement_id']);
}