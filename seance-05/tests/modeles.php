<?php

use App\Models\Equipement;
use App\Models\Pret;

define('DB_FILE', sys_get_temp_dir() . '/' . uniqid() . '.sqlite');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

$pdo = App\Core\Database::connexion();
$pdo->exec(file_get_contents(RACINE . '/schema.sql'));
echo "Base creee\n";

$echecs = $reussites = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs, $reussites;

    if ($condition) {
        echo "OK    : $message\n";
        $reussites++;
    } else {
        echo "ÉCHEC : $message\n";
        $echecs++;
    }
}

// tous()
verifier(count(Equipement::tous()) === 4, 'tous() renvoie les 4 equipements');

verifier(count(Equipement::tous('Rasp')) === 1, 'tous() filtre par designation');

verifier(Equipement::tous()[0]['reference'] === 'CA-007', 'tous() est bien trie par reference.');

// trouver()
$equipement = Equipement::trouver(1);
verifier($equipement['reference'] === 'VP-001', 'trouver() renvoie le bon equipement');
verifier(Equipement::trouver(999) === false, 'trouver() avec un id inexistant');

// disponibles()
verifier(count(Equipement::disponibles()) === 2, 'disponibles() ignore les pretes et en panne');

// estDisponible()
verifier(Equipement::estDisponible(3) === true, 'estDisponible() accepte un equipement disponible');
verifier(Equipement::estDisponible(2) === false, 'estDisponible() refuse un equipement prete');

// decompte()
verifier(Equipement::decompte()['Disponible'] === 2, 'decompte() compte les equipements disponibles');

// valider()
$valeurs = [
    'emprunteur'    => 'Rabe',
    'email'         => 'rabe@example.com',
    'equipement_id' => '1',
    'date_sortie'   => '2026-12-29',
    'date_retour'   => '2026-12-31',
    'remarques'     => '',
];

verifier(Pret::valider($valeurs) === [], 'valider() accepte un cas valide');

$erreurs = Pret::valider(array_merge($valeurs, ['email' => 'email-invalide']));
verifier(isset($erreurs['email']), 'valider() refuse un email invalide');

$erreurs = Pret::valider(array_merge($valeurs, ['equipement_id' => '2']));
verifier(isset($erreurs['equipement_id']), 'valider() refuse un equipement deja prete');

// enregistrer()
Pret::enregistrer($valeurs);
verifier(Equipement::trouver(1)['etat'] === 'Prêté', 'enregistrer() passe l\'equipement a « Prêté »');

// rendre()
$pret = Pret::deEquipement(1)[0];
Pret::rendre($pret['id']);
verifier(Equipement::trouver(1)['etat'] === 'Disponible', 'rendre() repasse l\'equipement a « Disponible »');

// valider()
$erreurs = Pret::valider(array_merge($valeurs, ['date_retour' => '2027-01-12']));
verifier($erreurs === [], 'valider() accepte un pret de 14 jours');

$erreurs = Pret::valider(array_merge($valeurs, ['date_retour' => '2027-01-13']));
verifier(isset($erreurs['date_retour']), 'valider() refuse un pret de 15 jours');

echo "$reussites tests réussis - $echecs échecs\n";

unlink(DB_FILE);
exit($echecs > 0 ? 1 : 0);
